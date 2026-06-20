<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\FilePrediction;

class PrediksiController extends Controller
{
    public function index()
    {
        $files = File::where('status', 'Sedang Menunggu')
            ->with(['prediction', 'perangkatDaerah'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.prediksi.prediksi', compact('files'));
    }
}
