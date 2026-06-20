<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\File;

class PetugasController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bidangId = $user->bidang_id;

        
        $files = File::with(['user', 'perangkatDaerah'])
            ->whereHas('perangkatDaerah', function ($query) use ($bidangId) {
                $query->where('id_bidang', $bidangId);
            })
            ->get();

        
        $jumlahDiterima = $files->where('status', 'Diterima')->count();
        $jumlahDitolak = $files->where('status', 'Ditolak')->count();
        $jumlahMenunggu = $files->where('status', 'Sedang Menunggu')->count();

        return view('petugas.dashboard', compact(
            'jumlahDiterima',
            'jumlahDitolak',
            'jumlahMenunggu'
        ));
    }
}
