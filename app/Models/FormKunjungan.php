<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormKunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan_forms'; // Nama tabel di database

    protected $fillable = [
        'id_mahram',
        'semester',
        'kamar',
    ];
}

