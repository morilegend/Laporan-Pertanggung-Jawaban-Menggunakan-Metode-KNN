<?php

namespace App\Http\Controllers\PerangkatDaerah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\File;

class PerangkatDaerahController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $jumlahDiterima = File::where('user_id', $userId)->where('status', 'Diterima')->count();
        $jumlahDitolak = File::where('user_id', $userId)->where('status', 'Ditolak')->count();
        $jumlahMenunggu = File::where('user_id', $userId)->where('status', 'Sedang Menunggu')->count();

        return view('perangkat_daerah.dashboard', compact('jumlahDiterima', 'jumlahDitolak', 'jumlahMenunggu'));
    }
}
