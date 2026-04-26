<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;
    
    protected $fillabel = ['nama','slug'];
    protected $table = 'kategoris';
    protected $primaryKey = 'id';
    public $timestamps = true;

    public function artikel(){
        return $this->hasMany('App\Models\Artikel');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
