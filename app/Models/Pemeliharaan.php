<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemeliharaan extends Model
{
    protected $fillable = [
        'kode_pemeliharaan',
        'barang_id',
        'user_id',
        'tanggal_pemeliharaan',
        'jenis_pemeliharaan',
        'deskripsi',
        'biaya',
        'teknisi',
        'status',
        'tanggal_selesai',
        'catatan'
    ];

    protected $casts = [
        'tanggal_pemeliharaan' => 'date',
        'tanggal_selesai' => 'date',
        'biaya' => 'decimal:2'
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}