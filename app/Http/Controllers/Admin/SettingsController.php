<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DatabaseBackup;
use App\Support\Settings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class SettingsController extends Controller
{
    public function index(Request $request, DatabaseBackup $backup): View
    {
        return view('admin.settings', [
            'admin' => $request->user(),
            'backups' => $backup->listBackups(),
        ] + Settings::all());
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => ['required', Rule::in(['update_ticket_prices', 'update_system_settings', 'update_notification_settings'])],
        ]);

        switch ($request->input('action')) {
            case 'update_ticket_prices':
                $data = $request->validate([
                    'price_dewasa' => ['required', 'integer', 'min:0'],
                    'price_anak' => ['required', 'integer', 'min:0'],
                    'price_keluarga' => ['required', 'integer', 'min:0'],
                ], [
                    'price_*.required' => 'Semua harga tiket wajib diisi.',
                    'price_*.integer' => 'Harga tiket harus berupa angka.',
                    'price_*.min' => 'Harga tiket tidak boleh negatif.',
                ]);
                Settings::set('ticket_prices', [
                    'dewasa' => (int) $data['price_dewasa'],
                    'anak' => (int) $data['price_anak'],
                    'keluarga' => (int) $data['price_keluarga'],
                ]);
                $message = 'Harga tiket berhasil diperbarui!';
                break;

            case 'update_system_settings':
                $data = $request->validate([
                    'max_tickets_per_order' => ['required', 'integer', 'min:1', 'max:100'],
                    'zoo_opening_hours' => ['required', 'date_format:H:i'],
                    'zoo_closing_hours' => ['required', 'date_format:H:i', 'after:zoo_opening_hours'],
                ], [
                    'max_tickets_per_order.required' => 'Maksimal tiket per order wajib diisi.',
                    'max_tickets_per_order.min' => 'Maksimal tiket per order minimal 1.',
                    'max_tickets_per_order.max' => 'Maksimal tiket per order tidak boleh lebih dari 100.',
                    'zoo_opening_hours.date_format' => 'Format jam buka harus HH:MM.',
                    'zoo_closing_hours.date_format' => 'Format jam tutup harus HH:MM.',
                    'zoo_closing_hours.after' => 'Jam tutup harus lebih lambat dari jam buka.',
                ]);
                Settings::set('system_settings', [
                    'maintenance_mode' => $request->boolean('maintenance_mode'),
                    'auto_confirm_orders' => $request->boolean('auto_confirm_orders'),
                    'max_tickets_per_order' => (int) $data['max_tickets_per_order'],
                    'zoo_opening_hours' => $data['zoo_opening_hours'],
                    'zoo_closing_hours' => $data['zoo_closing_hours'],
                ]);
                $message = 'Pengaturan sistem berhasil diperbarui!';
                break;

            default:
                Settings::set('notification_settings', collect(array_keys(Settings::DEFAULTS['notification_settings']))
                    ->mapWithKeys(fn ($key) => [$key => $key === 'sms_notifications' ? false : $request->boolean($key)])
                    ->all());
                $message = 'Pengaturan notifikasi berhasil diperbarui!';
        }

        return redirect()->route('admin.settings')->with('success_message', $message)
            ->with('active_section', $request->input('action'));
    }

    public function backup(Request $request, DatabaseBackup $backup): JsonResponse
    {
        try {
            $filename = $backup->create();
        } catch (Throwable $e) {
            Log::error('Backup gagal: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Gagal membuat backup database']);
        }

        $size = Storage::disk('local')->size(DatabaseBackup::BACKUP_DIR.'/'.$filename);

        return response()->json([
            'success' => true,
            'message' => 'Database backup berhasil dibuat!',
            'filename' => $filename,
            'size' => number_format($size / 1024, 2).' KB',
            'download_url' => route('admin.download', ['type' => 'backup', 'file' => $filename]),
        ]);
    }

    public function restore(Request $request, DatabaseBackup $backup): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'backup_file' => ['required', 'file', 'max:10240'],
        ], [
            'backup_file.required' => 'Pilih file backup (.sql) terlebih dahulu.',
            'backup_file.max' => 'Ukuran file backup maksimal 10 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $file = $request->file('backup_file');
        if (strtolower($file->getClientOriginalExtension()) !== 'sql') {
            return response()->json(['success' => false, 'message' => 'File harus berformat .sql'], 422);
        }

        try {
            $backup->restore($file->get());
            Log::info('Database restored by admin', ['admin' => $request->user()->id, 'file' => $file->getClientOriginalName()]);
        } catch (Throwable $e) {
            Log::error('Restore gagal: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Gagal me-restore database: '.$e->getMessage()], 422);
        }

        return response()->json(['success' => true, 'message' => 'Database berhasil di-restore!']);
    }
}
