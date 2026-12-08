<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;

class BukuController extends Controller
{
    public function index()
    {
        $title = 'Data Buku';
        $slug = 'buku';
        $dataBuku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->get();

        return view('buku.index', compact('title', 'slug', 'dataBuku'));
    }

    public function create()
    {
        $title = 'Tambah Data Buku';
        $slug = 'buku';
        $dataKategori = Kategori::all();

        return view('buku.create', compact('title', 'slug', 'dataKategori'));
    }

    public function store(Request $request)
    {
        Buku::create([
            'kd_buku'      => $request->kd_buku,
            'judul_buku'   => $request->judul_buku,
            'tahun_terbit' => $request->tahun_terbit,
            'kd_kategori'  => $request->kd_kategori,
        ]);

        return redirect('/buku');
    }

    public function edit($id)
    {
        $title = 'Edit Data Buku';
        $slug = 'buku';
        $dataBuku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->where('buku.kd_buku', $id)
            ->first();
        $dataKategori = Kategori::all();

        return view('buku.update', compact('title', 'slug', 'dataBuku', 'dataKategori'));
    }

    public function update(Request $request, $id)
    {
        Buku::where('kd_buku', $id)->update([
            'judul_buku'   => $request->judul_buku,
            'tahun_terbit' => $request->tahun_terbit,
            'kd_kategori'  => $request->kd_kategori,
        ]);

        return redirect('/buku');
    }

    public function destroy($id)
    {
        Buku::where('kd_buku', $id)->delete();
        return redirect('/buku');
    }
}