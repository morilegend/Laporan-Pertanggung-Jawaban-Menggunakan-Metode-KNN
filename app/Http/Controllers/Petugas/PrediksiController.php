<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\FilePrediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrediksiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bidangId = $user->bidang_id;

        $files = File::with(['prediction', 'perangkatDaerah'])
            ->where('status', 'Sedang Menunggu')
            ->whereHas('perangkatDaerah', function ($query) use ($bidangId) {
                $query->where('id_bidang', $bidangId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.prediksi.prediksi', compact('files'));
    }
}
