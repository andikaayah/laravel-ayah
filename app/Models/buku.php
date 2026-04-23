<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
 protected $primaryKey = 'id_buku';
 public $incrementing = false;
 protected $keyType = 'string';
 public $timestamps = false;
 protected $fillable = ['id_buku',
 'judul_buku'];   //
}
