<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Nicolaslopezj\Searchable\SearchableTrait;
use Spatie\ModelStatus\HasStatuses;

class Siswa extends Model
{
    use HasStatuses;
    use HasFactory;
    use SearchableTrait;
    protected $guarded = [];
    protected $fillable = ['nama', 'status', 'nisn', 'nama_kelas', 'wali_id', 'wali_status', 'angkatan', 'kelas', 'user_id', 'biaya_id', 'foto', 'tanggal_lahir', 'alamat'];

    /**
     * Get the user that owns the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the biaya that owns the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function biaya(): BelongsTo
    {
        return $this->belongsTo(Biaya::class);
    }

    /**
     * Get the wali that owns the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function wali(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_id');
    }

    protected $searchable = [

        'columns' => [
            'nama' => 20,
            'nisn' => 10,
        ],
    ];

    /**
     * Get all of the tagihan for the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function ($siswa) {
            $siswa->user_id = auth()->user()->id;
        });
        static::created(function ($siswa) {
            $siswa->setStatus('aktif');
        });
        static::updating(function ($siswa) {
            $siswa->user_id = auth()->user()->id;
        });
    }

    // protected function getFotoAttribute($value)
    // {
    //     $defaultFoto = 'images/default.png';
    //     if ($value == null) {
    //         return $defaultFoto;
    //     }
    //     return (Storage::exists($value)) ? $value : $defaultFoto;
    // }
}
