@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Keranjang Belanja</h1>
        <a href="{{ route('shop.index') }}" class="btn btn-secondary btn-sm">Kembali Belanja</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            @if(session('cart') && count(session('cart')) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('cart') as $id => $details)
                                <tr>
                                    <td>{{ $details['nama'] }}</td>
                                    <td>Rp {{ number_format($details['harga'], 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-right mt-3">
                    <h4>Total: Rp {{ number_format(collect(session('cart'))->sum('harga'), 0, ',', '.') }}</h4>
                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg">Checkout Sekarang</button>
                    </form>
                </div>
            @else
                <div class="text-center py-5">
                    <p class="text-muted">Keranjang kosong, bray.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection