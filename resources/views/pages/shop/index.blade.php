@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Reworked by ditz </h1>

        <div class="d-flex gap-2 align-items-center">

            <form method="GET" action="{{ route('shop.index') }}" class="d-flex gap-2">
                <input type="text" name="q" class="form-control" placeholder="Cari hoodie..." value="{{ $q }}">
                <button class="btn btn-primary">Cari</button>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Keranjang</a>

            </form>

            @auth
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button class="btn btn-danger">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary">Login</a>
                <a href="{{ route('register') }}" class="btn btn-success">Register</a>
                
            @endauth

        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($items->isEmpty())
        <div class="alert alert-warning">Belum ada produk available.</div>
    @else
        <div class="row">
            @foreach($items as $p)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="{{ asset('assets/img/'.$p->gambar) }}"
                             class="card-img-top"
                             style="height:180px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $p->nama }}</h5>
                            <div class="fw-bold">Rp {{ number_format($p->harga,0,',','.') }}</div>
                            <small class="text-muted">Stok: {{ $p->stok }}</small>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="{{ route('shop.show', $p->id) }}" class="btn btn-sm btn-primary w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
