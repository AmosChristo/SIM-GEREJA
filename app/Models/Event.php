<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    //
    use HasFactory;
    protected $table = 'events';
    protected $fillable = [
        'nama_event',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'deskripsi',
        'gambar',
        'kuota',

    ];

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}
