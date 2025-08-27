<?php

namespace App\Models;

use App\Traits\HasFormatRupiah;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Nicolaslopezj\Searchable\SearchableTrait;

class Tagihan extends Model
{
    use HasFactory;
    use HasFormatRupiah;
    use SearchableTrait;
    protected $guarded = [];
    protected $dates = ['tanggal_tagihan', 'tanggal_jatuh_tempo', 'tanggal_lunas'];
    protected $casts = [
        'tanggal_tagihan' => 'datetime',
        'tanggal_jatuh_tempo' => 'datetime',
        'tanggal_lunas' => 'datetime',
    ];
    protected $append = ['total_tagihan', 'total_pembayaran'];
    protected $with = ['user'];


    /**
     * Get the user that owns the Tagihan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all of the tagihanDetail for the Tagihan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tagihanDetails(): HasMany
    {
        return $this->hasMany(TagihanDetail::class);
    }

    /**
     * Get the siswa that owns the Tagihan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function getTanggalTagihanAttribute($value)
    {
        return Carbon::parse($value);
    }

    /**
     * Get all of the comments for the Tagihan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'tagihan_id');
    }

    public function getStatusTagihanWali()
    {
        if ($this->status == 'baru') {
            return 'Belum dibayar';
        } else if ($this->status == 'lunas') {
            return 'Sudah dibayar';
        }
        return $this->status;
    }

    public function scopeWaliSiswa($q)
    {
        return $q->whereIn('siswa_id', Auth::user()->siswa->pluck('id'));
    }
    public function totalTagihan(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->tagihanDetails()->sum('jumlah_biaya'),
        );
    }
    public function totalPembayaran(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->pembayaran()->sum('jumlah_bayar'),
        );
    }

    protected $searchable = [

        'columns' => [
            'siswas.nama' => 20,
            'siswas.nisn' => 15,
        ],
        'joins' => [
            'siswas' => ['siswas.id', 'tagihans.siswa_id'],
        ],
    ];

    public function updateStatus()
    {
        if ($this->total_pembayaran >= $this->total_tagihan) {
            $tanggalBayar = $this->pembayaran()
                ->orderBy('tanggal_bayar', 'desc')
                ->first()
                ->tanggal_bayar;
            $this->update([
                'status' => 'lunas',
                'tanggal_lunas' => $tanggalBayar
            ]);
        }
        if ($this->total_pembayaran > 0 && $this->total_pembayaran < $this->total_tagihan) {
            $this->update([
                'status' => 'angsur',
                'tanggal_lunas' => null
            ]);
        }
        if ($this->total_pembayaran <= 0) {
            $this->update([
                'status' => 'baru',
                'tanggal_lunas' => null
            ]);
        }
    }

    public function getStatusStyleAttribute()
    {
        if ($this->status == 'lunas') {
            return 'success';
        }
        if ($this->status == 'angsur') {
            return 'warning';
        }
        if ($this->status == 'baru') {
            return 'primary';
        }
    }

    public function getNomorTagihan()
    {
        return "SPP-SD-" . $this->id;
    }
}
