<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Marketplace - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>body { background: #f4f7fe; font-family: 'Poppins', sans-serif; }</style>
</head>
<body>
    <nav class="navbar navbar-dark mb-4 shadow-sm" style="background: linear-gradient(135deg, #4318FF 0%, #868CFF 100%);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('marketplace') }}">
                <i class="bi bi-rocket-takeoff-fill text-warning me-2"></i>FastCommerce
            </a>
            <div class="d-flex gap-3 align-items-center">
                <a href="{{ route('profile') }}" class="text-white text-decoration-none small me-2"><i class="bi bi-person-circle"></i> Halo, {{ Auth::user()->name }}</a>
                <a href="{{ route('keranjang') }}" class="btn btn-light btn-sm rounded-pill fw-bold px-3">
                    <i class="bi bi-cart3"></i> Keranjang
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf <button class="btn btn-danger btn-sm rounded-pill px-3">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <form action="{{ route('marketplace') }}" method="GET" class="row g-2">
                    <div class="col-md-7">
                        <input type="text" name="search" class="form-control rounded-pill" placeholder="Cari barang apa hari ini?" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select rounded-pill">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill" style="background: #4318FF; border:none;">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Rekomendasi Produk</h5>
            <a href="{{ route('pesanan.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Riwayat Pesanan Saya</a>
        </div>
        
        @if(session('success')) <div class="alert alert-success rounded-pill">{{ session('success') }}</div> @endif

        <div class="row g-4">
            @forelse($produks as $p)
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 transition" style="overflow: hidden;">
                    <div class="bg-light text-center py-5 border-bottom"><i class="bi bi-box-seam text-secondary" style="font-size: 4rem; opacity: 0.5;"></i></div>
                    <div class="card-body">
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2 rounded-pill">{{ $p->category }}</span>
                        <h6 class="fw-bold mb-1">{{ $p->name }}</h6>
                        <p class="text-muted small mb-2"><i class="bi bi-shop me-1"></i> {{ $p->seller->name ?? 'Toko' }}</p>
                        <h5 class="fw-bold text-dark mb-3">Rp {{ number_format($p->price) }}</h5>
                        
                        <form action="{{ route('keranjang.tambah') }}" method="POST">
                            @csrf <input type="hidden" name="id_produk" value="{{ $p->id }}">
                            <div class="d-flex gap-2">
                                <input type="number" name="jumlah" value="1" min="1" max="{{ $p->stock }}" class="form-control form-control-sm text-center" style="width: 60px;" required>
                                <button type="submit" class="btn btn-primary btn-sm flex-grow-1 rounded-pill fw-bold" style="background: #4318FF; border: none;">+ Keranjang</button>
                            </div>
                            <p class="small text-muted text-center mt-2 mb-0">Sisa Stok: {{ $p->stock }}</p>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <h5 class="text-muted">Produk tidak ditemukan.</h5>
            </div>
            @endforelse
        </div>
    </div>
</body>
</html>