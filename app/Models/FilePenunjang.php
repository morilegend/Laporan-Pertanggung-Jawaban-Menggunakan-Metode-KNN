<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilePenunjang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_file',
        'file_upload',
        'keterangan',
    ];
}
