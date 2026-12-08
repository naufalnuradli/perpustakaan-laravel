<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;

class BukuApiController extends Controller
{
    public function index()
    {
        $data = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diambil',
            'data'    => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kd_buku'      => 'required|unique:buku,kd_buku',
            'judul_buku'   => 'required',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
        ]);

        $buku = Buku::create($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil ditambahkan',
            'data'    => $buku
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['status' => false, 'message' => 'Data buku tidak ditemukan'], 404);
        }

        $buku->update($request->only(['judul_buku', 'tahun_terbit', 'kd_kategori']));

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diperbarui',
            'data'    => $buku
        ], 200);
    }

    public function destroy($id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['status' => false, 'message' => 'Data buku tidak ditemukan'], 404);
        }

        $buku->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil dihapus'
        ], 200);
    }
}