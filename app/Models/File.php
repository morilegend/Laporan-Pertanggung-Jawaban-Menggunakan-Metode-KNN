<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class File extends Model
{
    protected $table = 'files';

    protected $fillable = [
        'user_id',
        'perangkat_daerah_id',
        'tahun',
        'file_upload',
        'tanggal_upload',
        'status',
        'keterangan',
        'tanggal_diterima',
        'hardcopy',
        'softcopy',
    ];

    protected $casts = [
        'tanggal_upload' => 'datetime',
        'tanggal_diterima' => 'datetime',
    ];

    public function perangkatDaerah()
    {
        return $this->belongsTo(PerangkatDaerah::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function prediction()
    {
        return $this->hasOne(FilePrediction::class);
    }
}
