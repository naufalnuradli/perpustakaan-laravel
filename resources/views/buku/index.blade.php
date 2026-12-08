@extends('layoutadmin.main')

@section('content')
<table class="table table-bordered table-striped" id="example1">
    <thead>
        <tr>
            <th>KODE BUKU</th>
            <th>JUDUL BUKU</th>
            <th>KATEGORI</th>
            <th>TAHUN TERBIT</th>
            <th><a href="/buku/create" class="btn btn-success btn-sm">Tambah Data</a></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($dataBuku as $item)
        <tr>
            <td>{{ $item->kd_buku }}</td>
            <td>{{ $item->judul_buku }}</td>
            <td>{{ $item->nama_kategori }}</td>
            <td>{{ $item->tahun_terbit }}</td>
            <td>
                <a href="/buku/edit/{{ $item->kd_buku }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="/buku/destroy/{{ $item->kd_buku }}" class="btn btn-danger btn-sm" onclick="return confirm('Hapus buku ini?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection