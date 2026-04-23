<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class anggota extends Model
{ protected $primaryKey =
'id_anggota';
public $incrementing = false;
protected $keyType = 'string';
public $timestamps = false;
protected $fillale = ['id_anggota',
'nama_anggota'];
    //
}
