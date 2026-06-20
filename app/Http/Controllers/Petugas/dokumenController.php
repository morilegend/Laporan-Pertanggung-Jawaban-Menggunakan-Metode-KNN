<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class dokumenController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bidangId = $user->bidang_id;
        $files = File::with(['user', 'perangkatDaerah'])
            ->whereHas('perangkatDaerah', function ($query) use ($bidangId) {
                $query->where('id_bidang', $bidangId);
            })
            ->latest()
            ->get();

        return view('petugas.dokumen.dokumen', compact('files'));
    }

    public function show($id)
    {
        $file = File::with(['perangkatDaerah', 'user'])->findOrFail($id);
        return view('petugas.dokumen.dokumen_show_dan_edit', compact('file'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Diterima,Ditolak',
            'keterangan' => $request->status === 'Ditolak' ? 'required' : 'nullable',
        ]);

        $file = File::findOrFail($id);

        $file->status = $request->status;
        $file->keterangan = $request->status === 'Ditolak' ? $request->keterangan : null;
        $file->tanggal_diterima = $request->status === 'Diterima' ? now() : null;

        $file->save();

        
        if ($request->status === 'Diterima') {
            $knn = new \App\Http\Controllers\Petugas\KnnController();
            $knn->predict($file); 
        }

        return redirect()->route('petugas.dokumen.show', $file->id)
            ->with('success', 'Status berhasil diperbarui.');
    }
}
