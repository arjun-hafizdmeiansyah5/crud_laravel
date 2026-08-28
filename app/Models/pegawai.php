<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';

    protected $fillable = [
        'nip',
        'nama',
        'email',
        'jabatan',
        'departemen',
        'jenis_kelamin',
        'tanggal_masuk',
        'gaji',
        'no_telepon',
        'alamat',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'gaji' => 'decimal:2',
    ];
}

