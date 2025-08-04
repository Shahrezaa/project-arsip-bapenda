<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'tglupload' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,csv,jpg,jpeg,png|max:2048'

        ]);

        $path = $request->file('file')->store('dokumen');

        Berkas::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tglupload' => $request->tglupload,
            'file_path' => $path,
        ]);

        return redirect()->route('kelola.berkas')->with('success', 'File berhasil diupload');
    }
}
