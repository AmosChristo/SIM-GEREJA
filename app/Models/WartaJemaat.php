<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WartaJemaat extends Model
{
    //
    use HasFactory;
    protected $table = 'warta_jemaats';
    protected $fillable = ['judul', 'deskripsi', 'gambar'];
}
