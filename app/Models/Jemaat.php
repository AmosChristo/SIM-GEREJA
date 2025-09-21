<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\AnggotaKeluarga;
use App\Models\EventRegistration;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class Jemaat extends Model
{
    //
    use HasFactory;
    protected $fillable = ['user_id', 'nama_lengkap', 'alamat', 'anggota_keluarga'];
    protected $casts = [
        'anggota_keluarga' => 'array',
    ];

    public function anggotaKeluarga()
    {
        return $this->hasMany(AnggotaKeluarga::class);
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}
