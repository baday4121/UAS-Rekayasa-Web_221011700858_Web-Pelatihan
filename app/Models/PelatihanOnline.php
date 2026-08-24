<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelatihanOnline extends Model
{
    protected $primaryKey = 'id_pelatihan';

    protected $fillable = [
        'gambar', 
        'tema', 
        'mentor', 
        'platform', 
        'waktu'
    ];
}