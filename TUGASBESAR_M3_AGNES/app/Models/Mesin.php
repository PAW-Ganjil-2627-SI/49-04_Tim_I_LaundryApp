<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesin extends Model
{
    public $timestamps = false;

    protected $table = 'mesin';

    protected $fillable = [
        'nama',
        'jenis',
        'merek',
        'kapasitas',
        'status',
    ];
}