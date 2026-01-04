@extends('layout.templateAdmin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800">Checkout</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header fw-bold">Informasi Pengiriman</div>
                <div class="card-body">
                    <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Penerima</label>
                            <input type="text" name="nama_penerima" class="form-control" value="{{ old('nama_penerima') }}" required>
                            @error('nama_penerima')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa') }}" required>
                            @error('no_wa')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
                            @error('alamat')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label class="form-label">Kota/Kabupaten</label>
                                <input type="text" name="kota" class="form-control" value="{{ old('kota') }}" required>
                                @error('kota')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                            <div class="col-md-5 mb-3">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos') }}" required>
                                @error('kode_pos')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <hr>

                        <div class="mb-2 fw-bold">Pembayaran</div>
                        <div class="alert alert-info">
                            Transfer Bank Mandiri ke: <b>1234567890</b> a.n <b>Thrift Hoodie Shop</b>
                        </div>

                        <input type="hidden" name="metode_pembayaran" value="transfer_mandiri">

                        <div class="mb-3">
                            <label class="form-label">Upload Bukti Transfer (jpg/png/pdf)</label>
                            <input type="file" name="bukti_transfer" class="form-control" required>
                            @error('bukti_transfer')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <button class="btn btn-success">
                            Buat Pesanan
                        </button>
                        <a href="{{ route('cart.index') }}" class="btn btn-secondary ms-2">Kembali ke Keranjang</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header fw-bold">Ringkasan</div>
                <div class="card-body">
                    @foreach($cart as $c)
                        <div class="d-flex justify-content-between mb-2">
                            <div>{{ $c['nama'] }}</div>
                            <div>Rp {{ number_format($c['harga'],0,',','.') }}</div>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <div>Total</div>
                        <div>Rp {{ number_format($total,0,',','.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
