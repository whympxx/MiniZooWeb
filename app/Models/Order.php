<?php

namespace App\Models;

use App\Support\Settings;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    public const CREATED_AT = 'waktu_pesan';

    public const UPDATED_AT = null;

    public const KATEGORI = ['dewasa', 'anak', 'keluarga'];

    public const STATUS = ['pending', 'paid', 'failed'];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu Konfirmasi',
        'paid' => 'Dikonfirmasi',
        'failed' => 'Ditolak',
    ];

    public const KATEGORI_LABELS = [
        'dewasa' => 'Dewasa',
        'anak' => 'Anak-anak',
        'keluarga' => 'Keluarga',
    ];

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'tanggal',
        'jumlah',
        'kategori',
        'harga_satuan',
        'status',
        'metode_pembayaran',
        'waktu_bayar',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'integer',
            'harga_satuan' => 'integer',
            'waktu_pesan' => 'datetime',
            'waktu_bayar' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Harga per tiket: pakai harga yang tersimpan, atau harga saat ini untuk data lama. */
    public function pricePerTicket(): int
    {
        return $this->harga_satuan ?: Settings::ticketPrice($this->kategori);
    }

    public function totalPrice(): int
    {
        return $this->pricePerTicket() * $this->jumlah;
    }

    public function statusLabel(): string
    {
        if ($this->status === 'pending' && $this->waktu_bayar === null) {
            return 'Menunggu Pembayaran';
        }

        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    /** Cari pesanan dari kode tiket "ZOO-000123" (atau ID angka saja). */
    public static function findByTicketCode(string $code): ?self
    {
        $code = strtoupper(trim($code));
        if (! preg_match('/^(?:ZOO-?)?0*(\d+)$/', $code, $m)) {
            return null;
        }

        return self::find((int) $m[1]);
    }

    public function ticketCode(): string
    {
        return 'ZOO-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function kategoriLabel(): string
    {
        return self::KATEGORI_LABELS[$this->kategori] ?? ucfirst((string) $this->kategori);
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public static function paidRevenue(): int
    {
        return (int) static::status('paid')->get()->sum(fn (Order $o) => $o->totalPrice());
    }
}
