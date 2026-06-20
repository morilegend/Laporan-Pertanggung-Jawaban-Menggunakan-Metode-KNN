<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FilePenunjang;
use Illuminate\Support\Facades\Storage;


class file_penunjangController extends Controller
{
    public function index()
    {
        $files = FilePenunjang::latest()->get();
        return view('petugas.file_penunjang.file_penunjang', compact('files'));
    }
}
