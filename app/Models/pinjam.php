<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pinjam extends Model
{
protected $primaryKey = 'id_pinjam';
public $incrementing = false;
protected $keyType = 'string';
public $timestamps = false;
protected $fillable = 
['id_pinjam', 'id_anggota','id_buku','tanggal_pinjam'];

}
