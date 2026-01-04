@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">

    <a href="{{ route('shop.index') }}" class="btn btn-secondary btn-sm mb-3">← Kembali</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @php
        // status helper
        $reservedActive = ($item->status === 'reserved'
            && !empty($item->reserved_until)
            && \Carbon\Carbon::parse($item->reserved_until)->isFuture());

        $sold = ($item->status === 'sold' || (int)$item->stok <= 0);
    @endphp

    <div class="card shadow">
        <div class="card-body">
            <div class="row">

                <div class="col-md-5 mb-3 mb-md-0">
                    <img src="{{ asset('assets/img/'.$item->gambar) }}" class="img-fluid rounded" alt="Produk">
                </div>

                <div class="col-md-7">
                    <h2 class="h4 mb-1">{{ $item->nama }}</h2>
                    <h4 class="text-primary mb-3">Rp {{ number_format($item->harga,0,',','.') }}</h4>

                    @if(!empty($item->detail))
                        <p class="mb-3">{{ $item->detail }}</p>
                    @endif

                    <div class="mb-3">
                        @if($sold)
                            <span class="badge badge-danger">Sold</span>
                        @elseif($reservedActive)
                            <span class="badge badge-warning text-dark">Reserved</span>
                            <div class="small text-muted mt-1">
                                sampai {{ \Carbon\Carbon::parse($item->reserved_until)->format('H:i') }}
                            </div>
                        @else
                            <span class="badge badge-success">Available</span>
                        @endif

                        <span class="ml-2 text-muted">Stok: {{ $item->stok }}</span>
                    </div>

                    {{-- ACTIONS --}}
                    @auth
                        @if($sold)
                            <button class="btn btn-danger" disabled>Sold</button>

                        @elseif($reservedActive && $item->reserved_by_user_id !== auth()->id())
                            <button class="btn btn-secondary" disabled>Produk sedang di-checkout orang lain</button>

                        @else
                            {{-- Add to cart --}}
                            <form method="POST" action="{{ route('cart.add', $item->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-primary">
                                    Tambah ke Keranjang
                                </button>
                            </form>

                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary ml-2">
                                Lihat Keranjang
                            </a>
                        @endif
                    @else
                        <div class="alert alert-info">
                            Untuk beli/checkout, kamu harus login dulu.
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary ml-2">Register</a>
                    @endauth

                    <small class="text-muted d-block mt-3"> 
                        Barang hanya ada 1, cmon grab it fast!
                    </small>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
