@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">

    <a href="{{ route('shop.index') }}" class="btn btn-secondary btn-sm mb-3">
        ← Kembali
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <div class="row">

                <div class="col-md-5 mb-3 mb-md-0">
                    <img src="{{ asset('assets/img/'.$item->gambar) }}" class="img-fluid rounded" alt="{{ $item->nama }}">
                </div>

                <div class="col-md-7">
                    <h2 class="h4 font-weight-bold text-gray-900">{{ $item->nama }}</h2>
                    <h4 class="text-primary font-weight-bold">
                        Rp {{ number_format($item->harga,0,',','.') }}
                    </h4>

                    <p class="mt-3" style="white-space: pre-line;">
                        {{ $item->detail }}
                    </p>

                    <div class="mt-2">
                        @if(($item->status ?? 'available') === 'sold' || (int)($item->stok ?? 0) <= 0)
                            <span class="badge badge-danger">Sold</span>
                        @else
                            <span class="badge badge-success">Available</span>
                        @endif

                        <span class="ml-2 text-muted">
                            Stok: {{ $item->stok }}
                        </span>
                    </div>

                    <div class="mt-4 d-flex flex-wrap gap-2">
                        {{-- kalau barang sold / stok habis --}}
                        @if(($item->status ?? 'available') === 'sold' || (int)($item->stok ?? 0) <= 0)
                            <button class="btn btn-secondary" disabled>
                                Produk Habis
                            </button>

                        @else
                            {{-- kalau user sudah login --}}
                            @auth
                                <form method="POST" action="{{ route('cart.add', $item->id) }}" class="mr-2">
                                    @csrf
                                    <button class="btn btn-primary">
                                        Tambah ke Keranjang
                                    </button>
                                </form>

                                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                                    Lihat Keranjang
                                </a>
                            @endauth

                            {{-- kalau belum login --}}
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-primary">
                                    Login untuk beli
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-outline-info">
                                    Register
                                </a>
                            @endguest
                        @endif
                    </div>

                    <small class="text-muted d-block mt-3">
                        
                    </small>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
