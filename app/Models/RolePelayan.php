<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePelayan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_role',
        'deskripsi'
    ];
}
