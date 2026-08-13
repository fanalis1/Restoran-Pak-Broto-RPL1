<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class NotaPesanan extends Pivot
{
    use HasFactory;

    protected $table = 'nota_pesanan';

    protected $fillable = [
        'no_transaksi',

        'id_menu',
        
        'harga_satuan',
        'jumlah_pesanan',
        'harga_pesanan',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
