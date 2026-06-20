<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\File;
use App\Models\FilePenunjang;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalDokumen = File::where('status', 'Diterima')->count();
        $totalFilePenunjang = FilePenunjang::count();

        return view('admin.dashboard', compact('totalUsers', 'totalDokumen', 'totalFilePenunjang'));
    }
}
