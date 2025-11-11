<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index()
    {
        // Ambil daftar file di folder 'public/uploads'
        $files = Storage::files('public/uploads');
        return view('dashboard', compact('files'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:2048',
        ]);

        $request->file('file')->store('public/uploads');

        return redirect()->route('dashboard')->with('success', 'File berhasil diupload dan disimpan!');
    }
}
