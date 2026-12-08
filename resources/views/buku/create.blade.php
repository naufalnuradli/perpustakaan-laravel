@extends('layoutadmin.main')

@section('content')
<h4>Form Tambah Buku</h4>
<form method="POST" action="/buku/store">
    @csrf
    <div class="mb-3">
        <label class="form-label">Kode Buku</label>
        <input type="text" name="kd_buku" class="form-control" placeholder="Contoh: B001" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Judul Buku</label>
        <input type="text" name="judul_buku" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2099" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kd_kategori" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($dataKategori as $kat)
                <option value="{{ $kat->kd_kategori }}">{{ $kat->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <a href="/buku" class="btn btn-secondary">Kembali</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection