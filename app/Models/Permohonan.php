<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Permohonan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'permohonan';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'pemohon_id',
        'nomor_permohonan',
        'tanggal_permohonan',
        'status',
        'dibuat_oleh',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_permohonan' => 'date',
        ];
    }

    /**
     * Relasi: Permohonan dimiliki oleh satu pemohon.
     */
    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(Pemohon::class, 'pemohon_id');
    }

    /**
     * Relasi: Permohonan dibuat oleh satu user / petugas.
     */
    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /**
     * Relasi: Satu permohonan memiliki maksimal satu data paspor.
     */
    public function paspor(): HasOne
    {
        return $this->hasOne(Paspor::class, 'permohonan_id');
    }

    /**
     * Relasi: Satu permohonan dapat memiliki banyak dokumen.
     */
    public function dokumen(): HasMany
    {
        return $this->hasMany(Dokumen::class, 'permohonan_id');
    }

    /**
     * Relasi: Satu permohonan memiliki maksimal satu transaksi pengambilan.
     */
    public function pengambilan(): HasOne
    {
        return $this->hasOne(Pengambilan::class, 'permohonan_id');
    }

    /**
     * Relasi: Satu permohonan memiliki banyak riwayat status.
     */
    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class, 'permohonan_id');
    }
}
