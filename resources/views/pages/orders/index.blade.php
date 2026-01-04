@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Transaksi Penjualan</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $o)
                            <tr>
                                <td>{{ $o->id }}</td>
                                <td>{{ $o->user->name ?? '-' }}</td>
                                <td>{{ $o->user->email ?? '-' }}</td>
                                <td>{{ $o->tugas->nama ?? '-' }}</td>
                                <td>Rp {{ number_format($o->harga,0,',','.') }}</td>
                                <td><span class="badge bg-success">{{ $o->status }}</span></td>
                                <td>{{ $o->created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada transaksi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
