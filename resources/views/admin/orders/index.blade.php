@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800">Transaksi Penjualan</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Status Bayar</th>
                        <th>Bukti</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $o)
                        <tr>
                            <td>{{ $o->id }}</td>
                            <td>
                                {{ $o->user->name ?? 'Guest' }}<br>
                                <small class="text-muted">{{ $o->user->email ?? '-' }}</small>
                            </td>
                            <td>{{ $o->tugas->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($o->harga,0,',','.') }}</td>
                            <td>
                                @if($o->status_pembayaran === 'paid')
                                    <span class="badge bg-success">paid</span>
                                @else
                                    <span class="badge bg-warning text-dark">pending</span>
                                @endif
                            </td>
                            <td>
                                @if($o->bukti_transfer)
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="{{ asset('storage/'.$o->bukti_transfer) }}" target="_blank">
                                        Lihat
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $o->created_at }}</td>
                            <td>
                                @if($o->status_pembayaran !== 'paid')
                                    <form action="{{ route('admin.orders.paid', $o->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-success">Mark Paid</button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
