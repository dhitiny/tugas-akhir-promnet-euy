@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Catalogue Products</h1>

        <form method="GET" action="{{ route('shop.index') }}" class="d-flex" style="gap:8px;">
            <input type="text" name="q" class="form-control" placeholder="Cari hoodie..." value="{{ $q ?? '' }}">
            <button class="btn btn-primary">Cari</button>

            @auth
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Keranjang</a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
            @endauth
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- FIX: Pake $items, jangan $products --}}
    @if($items->isEmpty())
        <div class="alert alert-warning">Belum ada produk available.</div>
    @else
        <div class="row">
            @foreach($items as $p)
                @php
                    // reserved_until di DB biasanya string, jadi parse pakai Carbon
                    $reservedActive = ($p->status === 'reserved'
                        && !empty($p->reserved_until)
                        && \Carbon\Carbon::parse($p->reserved_until)->isFuture());

                    $sold = ($p->status === 'sold' || (int)$p->stok <= 0);
                @endphp

                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">

                        <img src="{{ asset('assets/img/'.$p->gambar) }}"
                             class="card-img-top"
                             style="height:180px; object-fit:cover;">

                        <div class="card-body">
                            <h5 class="card-title mb-1">{{ $p->nama }}</h5>
                            <div class="fw-bold mb-1">Rp {{ number_format($p->harga,0,',','.') }}</div>
                            <small class="text-muted d-block">Stok: {{ $p->stok }}</small>

                            <div class="mt-2">
                                @if($sold)
                                    <span class="badge badge-danger">Sold</span>
                                @elseif($reservedActive)
                                    <span class="badge badge-warning text-dark">Reserved</span>
                                    <div class="small text-muted">
                                        sampai {{ \Carbon\Carbon::parse($p->reserved_until)->format('H:i') }}
                                    </div>
                                @else
                                    <span class="badge badge-success">Available</span>
                                @endif
                            </div>
                        </div>

                        <div class="card-footer bg-white">
                            @if($sold)
                                <button class="btn btn-sm btn-danger w-100" disabled>Sold</button>
                            @elseif($reservedActive)
                                <button class="btn btn-sm btn-secondary w-100" disabled>Sedang di-checkout</button>
                            @else
                                <a href="{{ route('shop.show', $p->id) }}" class="btn btn-sm btn-primary w-100">
                                    Lihat Detail
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection