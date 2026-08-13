<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Resep extends Pivot
{
    use HasFactory;

    protected $table = 'resep';

    protected $fillable = [
        'id',

        'id_menu',
        'id_bahan_baku',

        'takaran',
        'satuan_takaran',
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
