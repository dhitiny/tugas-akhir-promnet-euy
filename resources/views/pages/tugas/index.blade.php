@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Produk</h1>

        {{-- tombol tambah --}}
        <a href="{{ route('tugas.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Gambar</th>
                            <th>Harga</th>
                            <th>Detail</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Tanggal Pembelian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if ($tugas->isEmpty())
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data</td>
                            </tr>
                        @else
                            @foreach ($tugas as $data)
                                <tr>
                                    <td>{{ $data->nama }}</td>

                                    <td class="text-center">
                                        <img class="rounded"
                                            src="{{ asset('assets/img/' . $data->gambar) }}"
                                            alt="Produk"
                                            style="width: 50px; height: 50px; object-fit: cover;">
                                    </td>

                                    <td>Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                                    <td>{{ $data->detail }}</td>
                                    <td class="text-center">{{ $data->stok }}</td>

                                    {{-- ✅ STATUS HARUS DI DALAM <td> --}}
                                    <td>
                                        @if($data->status === 'sold')
                                            <span class="badge badge-danger">Sold</span>
                                        @elseif($data->status === 'reserved')
                                            <span class="badge badge-warning">Reserved</span>
                                            @if(!empty($data->reserved_until))
                                                <div class="small text-muted">
                                                    sampai {{ \Carbon\Carbon::parse($data->reserved_until)->format('H:i') }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="badge badge-success">Available</span>
                                        @endif
                                    </td>

                                    {{-- kalau belum ada field tanggal pembelian, amanin biar nggak error --}}
                                    <td>
                                        {{ $data->tanggal_pembelian ?? '-' }}
                                    </td>

                                    <td class="text-center">
                                        {{-- tombol edit --}}
                                        <a href="{{ route('tugas.edit', $data->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        {{-- tombol hapus --}}
                                        <form action="{{ route('tugas.destroy', $data->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        @endif
                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>
@endsection
