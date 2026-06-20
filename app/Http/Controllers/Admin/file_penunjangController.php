<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FilePenunjang;
use Illuminate\Support\Facades\Storage;

class file_penunjangController extends Controller
{

    public function index()
    {
        $files = FilePenunjang::latest()->get();
        return view('admin.file_penunjang.file_penunjang', compact('files'));
    }

    public function create()
    {
        return view('admin.file_penunjang.file_penunjang_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_file' => 'required|string|max:255',
            'file_upload' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx,xlsx,xls',
            'keterangan' => 'nullable|string',
        ]);

        $file = $request->file('file_upload');
        $originalName = $file->getClientOriginalName();
        $path = $file->storeAs('public/file_penunjang', $originalName);

        FilePenunjang::create([
            'nama_file' => $request->nama_file,
            'file_upload' => $path,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.file_penunjang')->with('success', 'File Berhasil Ditambahkan.');
    }

    public function show($id)
    {
        $file = FilePenunjang::findOrFail($id);
        return view('admin.file_penunjang.file_penunjang_show_dan_edit', compact('file'));
    }


    public function edit($id)
    {
        $file = FilePenunjang::findOrFail($id);
        return view('admin.file_penunjang.edit', compact('file'));
    }

    public function update(Request $request, $id)
    {
        $file = FilePenunjang::findOrFail($id);

        $request->validate([
            'nama_file' => 'required|string|max:255',
            'file_upload' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xlsx,xls',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('file_upload')) {
            if ($file->file_upload && Storage::exists($file->file_upload)) {
                Storage::delete($file->file_upload);
            }
            $newFile = $request->file('file_upload');
            $newName = $newFile->getClientOriginalName();
            $filePath = $newFile->storeAs('public/file_penunjang', $newName);

            $file->file_upload = $filePath;
        }

        $file->nama_file = $request->nama_file;
        $file->keterangan = $request->keterangan;
        $file->save();

        return redirect()->route('admin.file_penunjang.show', $file->id)->with('success', 'File berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $file = FilePenunjang::findOrFail($id);

        if ($file->file_upload && Storage::exists($file->file_upload)) {
            Storage::delete($file->file_upload);
        }

        $file->delete();

        return redirect()->route('admin.file_penunjang')->with('success', 'File berhasil dihapus.');
    }
}
