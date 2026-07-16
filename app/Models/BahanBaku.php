<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_bakus';

    protected $fillable = [
        'nama_item',
        'satuan',
        'harga_satuan',
        'stok_saat_ini',
        'stok_minimum',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'stok_saat_ini' => 'decimal:2',
        'stok_minimum' => 'decimal:2',
    ];

    public function getStokMenipisAttribute(): bool
    {
        return $this->stok_saat_ini <= $this->stok_minimum;
    }
}