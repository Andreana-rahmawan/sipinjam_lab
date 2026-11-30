<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alat extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'alats';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'kategori_id',
        'kode_alat',
        'nama_alat',
        'stok_total',
        'stok_tersedia',
        'kondisi',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stok_total' => 'integer',
            'stok_tersedia' => 'integer',
        ];
    }

    /**
     * Get the category of the tool.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriAlat::class, 'kategori_id');
    }

    /**
     * Get the borrowing records for this tool.
     */
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'alat_id');
    }

    /**
     * Scope a query to only include tools available for borrowing.
     */
    public function scopeTersediaUntukPinjam(Builder $query): Builder
    {
        return $query->where('stok_tersedia', '>', 0)
            ->where('kondisi', 'Baik');
    }

    /**
     * Calculate the total quantity currently borrowed.
     */
    public function jumlahSedangDipinjam(): int
    {
        return (int) $this->peminjamans()
            ->where('status', 'Dipinjam')
            ->sum('jumlah_pinjam');
    }
}
