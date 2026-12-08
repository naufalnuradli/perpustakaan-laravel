@extends('layoutadmin.main')

@section('content')
<h4>Form Edit Buku</h4>
<form method="POST" action="/buku/update/{{ $dataBuku->kd_buku }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Kode Buku</label>
        <input type="text" class="form-control" value="{{ $dataBuku->kd_buku }}" disabled>
    </div>
    <div class="mb-3">
        <label class="form-label">Judul Buku</label>
        <input type="text" name="judul_buku" class="form-control" value="{{ $dataBuku->judul_buku }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" value="{{ $dataBuku->tahun_terbit }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kd_kategori" class="form-control" required>
            @foreach ($dataKategori as $kat)
                <option value="{{ $kat->kd_kategori }}" {{ ($kat->kd_kategori == $dataBuku->kd_kategori) ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <a href="/buku" class="btn btn-secondary">Kembali</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection