<?php

namespace App\Models;

use Attribute;
use Illuminate\Database\Eloquent\Casts\Attribute as CastsAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $dates = ['tanggal_bayar', 'tanggal_konfirmasi'];
    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'tanggal_konfirmasi' => 'datetime',
    ];
    protected $with = ['tagihan', 'user'];
    protected $append = ['status_konfirmasi'];


    /**
     * Get the pembayaran that owns the Pembayaran
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class, 'tagihan_id');
    }

    /**
     * Get the user that owns the Pembayaran
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        static::created(function ($pembayaran) {
            $pembayaran->tagihan->updateStatus();
        });
        static::updated(function ($pembayaran) {
            $pembayaran->tagihan->updateStatus();
        });
        static::deleted(function ($pembayaran) {
            $pembayaran->tagihan->updateStatus();
        });
        static::creating(function ($pembayaran) {
            $pembayaran->user_id = auth()->user()->id;
        });
        static::updating(function ($pembayaran) {
            $pembayaran->user_id = auth()->user()->id;
        });
    }

    /**
     * Get the wali that owns the Pembayaran
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function wali(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_id');
    }

    /**
     * Get the bankSekolah that owns the Pembayaran
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bankSekolah(): BelongsTo
    {
        return $this->belongsTo(BankSekolah::class);
    }

    /**
     * Get the waliBank that owns the Pembayaran
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function waliBank(): BelongsTo
    {
        return $this->belongsTo(WaliBank::class);
    }

    public function statusKonfirmasi(): CastsAttribute
    {
        return CastsAttribute::make(
            get: fn($value) => ($this->tanggal_konfirmasi == null) ? 'Belum Dikonfirmasi' : 'Sudah Dikonfirmasi',
        );
    }

    public function getStatusStyleAttribute()
    {
        if ($this->tanggal_konfirmasi == null) {
            return 'secondary';
        }
        return 'success';
    }
}
