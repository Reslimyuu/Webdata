<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $allBuku = Buku::all();
        return view('buku.index', compact('allBuku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $Penerbit = Penerbit::all();
        $Kategori = Kategori::all();
        return view('buku.create', compact('Penerbit', 'Kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validasi Data
        $validateData = $request->validate([
            'nama_buku' => 'required|max:100',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|date_format:Y',
            'kategori_id' => 'required|exists:kategoris,id',
            'penerbit_id' => 'required|exists:penerbits,id'
        ]);

        // Menyimpan Data
        Buku::create($validateData);

        // Redirect ke index penerbit
        return redirect()->route('buku.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        $Penerbit = Penerbit::all();
        $Kategori = Kategori::all();
        return view('buku.show', compact('buku', 'Penerbit', 'Kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        $Penerbit = Penerbit::all();
        $Kategori = Kategori::all();
        return view('buku.edit', compact('buku', 'Penerbit', 'Kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        // Validasi Data
        $validateData = $request->validate([
            'nama_buku' => 'required|max:100',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|date_format:Y',
            'kategori_id' => 'required|exists:kategoris,id',
            'penerbit_id' => 'required|exists:penerbits,id'
        ]);

        // Update Data
        $buku->update($validateData);

        // Redirect ke index buku
        return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
         // Delete Data
        $buku->delete();

        return redirect()->route('buku.index');
    }
}
