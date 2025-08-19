<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MahraForm extends Model
{
    use HasFactory;

    protected $table = 'mahram_forms'; // Nama tabel di database

    protected $fillable = [
        'nama_ortu',
        'hubungan',
        'nama_mahasiswi',
        'prodi',
        'kk_file',
        'ktp_file',
    ];
}

