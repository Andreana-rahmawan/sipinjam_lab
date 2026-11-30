<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'peminjamans';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'alat_id',
        'user_id',
        'nama_peminjam',
        'nim_peminjam',
        'jumlah_pinjam',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_pinjam' => 'integer',
            'tgl_pinjam' => 'date',
            'tgl_kembali' => 'date',
        ];
    }

    /**
     * Get the borrowed tool.
     */
    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }

    /**
     * Get the lab staff user who recorded the borrowing.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
