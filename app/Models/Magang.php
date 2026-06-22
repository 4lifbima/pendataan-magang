<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magang extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'magang';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nim_anggota_1',
        'nama_anggota_1',
        'nim_anggota_2',
        'nama_anggota_2',
        'instansi',
        'kecamatan',
        'kabupaten_kota',
        'rencana_aplikasi',
        'durasi',
        'status_lokasi',
        'is_verified',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_verified' => 'boolean',
    ];

    /**
     * Get the user that owns the magang.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
