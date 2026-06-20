<?php

namespace App\Http\Controllers\PerangkatDaerah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\File;
use App\Models\PerangkatDaerah;
use Illuminate\Support\Facades\Storage;

class file_uploadController extends Controller
{
    public function index()
    {
        $files = File::where('user_id', Auth::id())->get();
        $perangkatDaerahList = PerangkatDaerah::all();
        return view('perangkat_daerah.file_upload.file_upload', compact('files', 'perangkatDaerahList'));
    }

    public function create()
    {
        $perangkatDaerahList = PerangkatDaerah::all();
        return view('perangkat_daerah.file_upload.file_upload_create', compact('perangkatDaerahList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'perangkat_daerah_id' => 'required|exists:perangkat_daerahs,id',
            'tahun' => 'required|digits:4',
            'file_upload' => 'required|file',
            'hardcopy' => 'nullable|boolean',
            'softcopy' => 'nullable|boolean',
            'keterangan' => 'nullable|string',
        ]);

        
        $originalName = $request->file('file_upload')->getClientOriginalName();
        $path = $request->file('file_upload')->storeAs('public/uploads', $originalName);

        
        $file = File::create([
            'user_id' => Auth::id(),
            'perangkat_daerah_id' => $validated['perangkat_daerah_id'],
            'tahun' => $validated['tahun'],
            'file_upload' => str_replace('public/', '', $path),
            'status' => 'Sedang Menunggu',
            'keterangan' => $validated['keterangan'] ?? null,
            'hardcopy' => $validated['hardcopy'] ?? false,
            'softcopy' => $validated['softcopy'] ?? false,
        ]);

        
        $knn = new \App\Http\Controllers\Petugas\KnnController();
        $knn->predict($file);

        return redirect()->route('perangkat_daerah.file_upload.index')
            ->with('success', 'File berhasil diupload dan prediksi disimpan.');
    }

    public function show($id)
    {
        $file = File::findOrFail($id);
        $perangkatDaerahList = PerangkatDaerah::all();
        return view('perangkat_daerah.file_upload.file_upload_show_dan_edit', compact('file', 'perangkatDaerahList'));
    }

    public function destroy($id)
    {
        $file = File::findOrFail($id);
        $path = 'public/' . $file->file_upload;

        if (Storage::exists($path)) {
            Storage::delete($path);
        }

        $file->delete();

        return redirect()->route('perangkat_daerah.file_upload.index')->with('success', 'File berhasil dihapus.');
    }

    public function update(Request $request, $id)
    {
        $file = File::findOrFail($id);
        $request->validate([
            'perangkat_daerah_id' => 'required|exists:perangkat_daerahs,id',
            'tahun' => 'required|digits:4|integer',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,png|max:5120',
            'keterangan' => $file->status === 'Ditolak' ? 'required|string' : 'nullable|string',
        ]);


        $file->perangkat_daerah_id = $request->perangkat_daerah_id;
        $file->tahun = $request->tahun;
        $file->keterangan = $request->keterangan;

        if ($request->hasFile('file_upload')) {
            if ($file->file_upload && Storage::exists('public/' . $file->file_upload)) {
                Storage::delete('public/' . $file->file_upload);
            }

            $uploadedFile = $request->file('file_upload');
            $originalName = $uploadedFile->getClientOriginalName();
            $path = $uploadedFile->storeAs('public/uploads', $originalName);
            $file->file_upload = str_replace('public/', '', $path);
        }

        $file->save();

        return redirect()->route('perangkat_daerah.file_upload.show', $file->id)->with('success', 'File berhasil diperbarui.');
    }
}
