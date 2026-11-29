<?php

namespace App\Services;

use App\Support\Settings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Backup database dengan PHP murni (tidak butuh mysqldump di PATH).
 * Hasilnya file .sql berisi struktur (khusus MySQL/MariaDB) dan data.
 */
class DatabaseBackup
{
    public const BACKUP_DIR = 'backups';

    public const TABLES = ['users', 'orders', 'settings', 'login_logs'];

    public function create(): string
    {
        $connection = DB::connection();
        $isMysql = in_array($connection->getDriverName(), ['mysql', 'mariadb'], true);
        $pdo = $connection->getPdo();

        $sql = "-- Zoo Management System backup\n-- Dibuat: ".now()->toDateTimeString()."\n\n";
        if ($isMysql) {
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        }

        foreach (self::TABLES as $table) {
            if ($isMysql) {
                $create = (array) DB::selectOne("SHOW CREATE TABLE `$table`");
                $sql .= "DROP TABLE IF EXISTS `$table`;\n".end($create).";\n\n";
            } else {
                $sql .= "DELETE FROM `$table`;\n";
            }

            foreach (DB::table($table)->get() as $row) {
                $row = (array) $row;
                $columns = implode(', ', array_map(fn ($c) => "`$c`", array_keys($row)));
                $values = implode(', ', array_map(
                    fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v),
                    array_values($row)
                ));
                $sql .= "INSERT INTO `$table` ($columns) VALUES ($values);\n";
            }
            $sql .= "\n";
        }

        if ($isMysql) {
            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        }

        $filename = 'backup_'.now()->format('Y-m-d_H-i-s').'.sql';
        Storage::disk('local')->put(self::BACKUP_DIR.'/'.$filename, $sql);

        return $filename;
    }

    public function lastBackupTime(): ?string
    {
        $files = Storage::disk('local')->files(self::BACKUP_DIR);
        if (! $files) {
            return null;
        }

        $latest = collect($files)->max(fn ($f) => Storage::disk('local')->lastModified($f));

        return date('Y-m-d H:i:s', $latest);
    }

    /** @return array<int, array{filename: string, size: string, modified_at: string, download_url: string}> */
    public function listBackups(): array
    {
        $disk = Storage::disk('local');

        return collect($disk->files(self::BACKUP_DIR))
            ->filter(fn ($path) => str_ends_with(strtolower($path), '.sql'))
            ->map(function (string $path) use ($disk) {
                $filename = basename($path);

                return [
                    'filename' => $filename,
                    'size' => number_format($disk->size($path) / 1024, 2).' KB',
                    'modified_ts' => $disk->lastModified($path),
                    'modified_at' => date('d M Y H:i', $disk->lastModified($path)),
                    'download_url' => route('admin.download', ['type' => 'backup', 'file' => $filename]),
                ];
            })
            ->sortByDesc('modified_ts')
            ->values()
            ->all();
    }

    public function restore(string $sql): void
    {
        $trimmed = trim($sql);
        if ($trimmed === '') {
            throw new \InvalidArgumentException('File backup kosong.');
        }

        if (! preg_match('/\b(INSERT\s+INTO|CREATE\s+TABLE|DELETE\s+FROM)\s+`?(users|orders|settings|login_logs)`?/i', $trimmed)) {
            throw new \InvalidArgumentException('File SQL tidak valid untuk sistem Kebun Binatang Safari.');
        }

        $connection = DB::connection();
        $isMysql = in_array($connection->getDriverName(), ['mysql', 'mariadb'], true);

        // Matikan pengecekan foreign key DI LUAR transaksi: di SQLite, PRAGMA foreign_keys
        // diabaikan bila dijalankan di dalam transaksi.
        $connection->statement($isMysql ? 'SET FOREIGN_KEY_CHECKS=0' : 'PRAGMA foreign_keys = OFF');

        try {
            $runRestore = function () use ($trimmed, $connection) {
                // Kosongkan tabel dari anak ke induk (login_logs → orders → users) agar tidak bentrok
                // dengan foreign key maupun ID lama, walau PRAGMA di atas tidak berlaku (mis. di dalam transaksi).
                foreach (array_reverse(self::TABLES) as $table) {
                    $connection->table($table)->delete();
                }

                $connection->unprepared($trimmed);
            };

            // DDL MySQL (DROP/CREATE TABLE) memicu implicit commit, jadi transaksi hanya untuk SQLite
            $isMysql ? $runRestore() : $connection->transaction($runRestore);
        } finally {
            $connection->statement($isMysql ? 'SET FOREIGN_KEY_CHECKS=1' : 'PRAGMA foreign_keys = ON');
        }

        Settings::clearCache();
    }
}
