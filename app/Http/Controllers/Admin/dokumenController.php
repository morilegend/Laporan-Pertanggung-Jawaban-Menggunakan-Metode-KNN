<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;

class dokumenController extends Controller
{
    public function index()
    {
        $files = File::with(['user', 'perangkatDaerah'])->where('status', 'Diterima')->latest()->get();

        return view('admin.dokumen.dokumen', compact('files'));
    }

    public function show($id)
    {
        $file = File::with(['perangkatDaerah', 'user'])->findOrFail($id);
        return view('admin.dokumen.dokumen_show_dan_edit', compact('file'));
    }

    public function update(Request $request, $id)
    {
        $file = File::findOrFail($id);

        $file->hardcopy = $request->has('hardcopy');
        $file->softcopy = $request->has('softcopy');

        $file->save();

        return redirect()->route('admin.dokumen', $file->id)
            ->with('success', 'Perubahan berhasil disimpan.');
    }
}
