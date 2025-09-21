<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class AnggotaKeluarga extends Model
{
    //
    use HasFactory;
    protected $table = 'anggota_keluargas';
    protected $fillable = [
        'jemaat_id',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'golongan_darah',
        'status_menikah',
        'status_baptis',
        'nomor_hp'
    ];

    public function jemaat()
    {
        return $this->belongsTo(Jemaat::class);
    }
}
