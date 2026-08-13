<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanTransaksi extends Model
{
    use HasFactory;

    protected $table = 'laporan_transaksi';

    protected $primaryKey = 'no_transaksi';

    protected $keyType = 'string';

    protected $fillable = [
        'no_transaksi',

        'nip',

        'nama_pelanggan',
        'no_meja',
        'harga_bayar',
        'harga_kembalian',
        'total_harga',
        'status',
        'history',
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

    public function menu()
    {
        return $this->belongsToMany(Menu::class, 'nota_pesanan', 'no_transaksi', 'id_menu')->withPivot(['jumlah_pesanan', 'harga_satuan', 'harga_pesanan'])->using(NotaPesanan::class);
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'nip');
    }
}
