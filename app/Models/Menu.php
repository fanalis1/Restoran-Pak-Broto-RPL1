<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $fillable = [
        'id',

        'nama',
        'harga',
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

    public function bahanBaku()
    {
        return $this->belongsToMany(BahanBaku::class, 'resep', 'id_menu', 'id_bahan_baku')->withPivot(['takaran', 'satuan_takaran'])->using(Resep::class);
    }

    public function laporanTransaksi()
    {
        return $this->belongsToMany(LaporanTransaksi::class, 'nota_pesanan', 'id_menu', 'no_transaksi')->withPivot(['jumlah_pesanan', 'harga_satuan', 'harga_pesanan'])->using(NotaPesanan::class);
    }
}