@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Data</h1>

    {{-- tampil error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tugas.update', $tugas->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control"
                   value="{{ old('nama', $tugas->nama) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" min="0"
                   value="{{ old('harga', $tugas->harga) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Detail</label>
            <textarea name="detail" class="form-control" rows="3">{{ old('detail', $tugas->detail) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" min="0"
                   value="{{ old('stok', $tugas->stok) }}">
            <small class="text-muted">Kalau stok 0, status otomatis jadi sold</small>
        </div>

        {{-- tanggal pembelian (kalau mau bisa diedit) --}}
        <div class="mb-3">
            <label class="form-label">Tanggal Pembelian</label>
            <input type="date" name="tanggal_pembelian" class="form-control"
                   value="{{ old('tanggal_pembelian', optional($tugas->tanggal_pembelian)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <div class="mb-2">
                <img src="{{ asset('assets/img/' . $tugas->gambar) }}" width="90" class="rounded">
            </div>
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Kosongkan kalau tidak ingin ganti gambar.</small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('tugas.index') }}" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection
