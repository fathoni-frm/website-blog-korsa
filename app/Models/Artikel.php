<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;

    protected $fillabel = ['judul', 'kategori_id', 'konten', 'gambar', 'slug'];
    protected $table = 'artikels';
    protected $primaryKey = 'id';
    public $timestamps = true;

    public function kategori(){
        return $this->belongsTo('App\Models\Kategori');
    }
}
