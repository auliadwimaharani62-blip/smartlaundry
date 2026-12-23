<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'Menunggu Penjemputan';
    public const STATUS_PROSES = 'Proses Cuci';
    public const STATUS_SIAP = 'Siap Diantar/Diambil';
    public const STATUS_SELESAI = 'Selesai';

    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_PROSES,
        self::STATUS_SIAP,
        self::STATUS_SELESAI,
    ];

    public const PAYMENT_BELUM = 'Belum Bayar';
    public const PAYMENT_LUNAS = 'Lunas';

    public const PAYMENT_STATUSES = [
        self::PAYMENT_BELUM,
        self::PAYMENT_LUNAS,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_code',
        'customer_id',
        'package_id',
        'weight_or_qty',
        'total_price',
        'is_pickup',
        'pickup_address',
        'notes',
        'status',
        'payment_status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'weight_or_qty' => 'decimal:2',
        'total_price' => 'integer',
        'is_pickup' => 'boolean',
    ];

    /**
     * Pelanggan pemilik transaksi.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Paket laundry yang dipilih.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    /**
     * Buat kode nota unik otomatis dengan format INV-YYYYXXXX.
     */
    public static function generateInvoiceCode(): string
    {
        $year = date('Y');
        $prefix = "INV-{$year}";

        $lastCode = self::where('invoice_code', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('invoice_code');

        $nextNumber = $lastCode
            ? ((int) substr($lastCode, strlen($prefix))) + 1
            : 1;

        do {
            $code = $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (self::where('invoice_code', $code)->exists());

        return $code;
    }

    /**
     * Format total harga ke Rupiah.
     */
    public function formattedTotalPrice(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Kelas badge Bootstrap 5 berdasarkan status pengerjaan cucian.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'bg-warning text-dark',
            self::STATUS_PROSES => 'bg-info text-dark',
            self::STATUS_SIAP => 'bg-primary',
            self::STATUS_SELESAI => 'bg-success',
            default => 'bg-secondary',
        };
    }

    /**
     * Kelas badge Bootstrap 5 berdasarkan status pembayaran.
     */
    public function paymentBadgeClass(): string
    {
        return $this->payment_status === self::PAYMENT_LUNAS
            ? 'bg-success-subtle text-success border border-success-subtle'
            : 'bg-danger-subtle text-danger border border-danger-subtle';
    }
}
