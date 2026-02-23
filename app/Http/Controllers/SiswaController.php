<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;

class SiswaController extends Controller
{
    
    // HALAMAN SISWA
    public function index()
    {
        $aspirasi = Aspirasi::with(['responses.user'])
            ->where('user_id', auth()->id())
            ->get();

        return view('siswa.index', compact('aspirasi'));
    }


    // FORM ASPIRASI BARU
    public function create()
    {
        $kategori = Kategori::all();
        return view('siswa.create', compact('kategori'));
    }

    // SIMPAN ASPIRASI 
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'desc' => 'required|string',
            'kategori_id' => 'required|exists:kategori,id',
            'photo' => 'nullable|image|max:2048'
        ]);

        $foto = null;
        if ($request->hasFile('photo')) {
            $foto = $request->file('photo')->store('aspirasi', 'public');
        }

        Aspirasi::create([
            'title' => $request->title,
            'desc' => $request->desc,
            'kategori_id' => $request->kategori_id,
            'user_id' => auth()->id(),
            'photo' => $foto,
            'status' => 'dikirim'
        ]);

    return redirect('/siswa')->with('success', 'Aspirasi berhasil disimpan');
    }

    public function komentarSiswa(Request $request, $id)
    {
        $request->validate([
            'pesan' => 'required'
        ]);

        $asp = Aspirasi::findOrFail($id);

        // kalau sudah selesai, komentar ditutup
        if ($asp->status === 'selesai') {
            return back();
        }

        $asp->responses()->create([
            'user_id' => auth()->id(),
            'pesan' => $request->pesan
        ]);

        return back();
    }
}
