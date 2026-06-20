<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilePrediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_id',
        'prediksi_lama_diterima',
        'prediksi_tanggal_diterima',
    ];

    public function file()
    {
        return $this->belongsTo(File::class);
    }
}
