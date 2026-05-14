<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    protected $fillable = [
        'nama',
        'golongan_darah',
        'no_hp',
        'lokasi',
        'status'
    ];
}