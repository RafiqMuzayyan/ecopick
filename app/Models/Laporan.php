<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{   
    protected $table = 'laporan';
    protected $fillable = [
        'nama',
        'no_hp',
        'lokasi',
        'latitude',
        'longitude',
        'deskripsi',
        'foto',
        'status',
    ];
}
