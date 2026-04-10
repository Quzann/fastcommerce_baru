<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Marketplace - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">FastCommerce</a>
            <div class="d-flex gap-3">
                <a href="{{ route('keranjang') }}" class="btn btn-light btn-sm">🛒 Keranjang</a>
                <form action="{{ route('logout') }}" method="POST">@csrf <button class="btn btn-danger btn-sm">Keluar</button></form>
            </div>
        </div>
    </nav>

    <div class="container">
        <h4 class="fw-bold mb-4">Produk Terbaru</h4>
        <div class="row">
            @foreach($produks as $p)
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <span class="badge bg-info mb-2">{{ $p->category }}</span>
                        <h6 class="fw-bold">{{ $p->name }}</h6>
                        <p class="text-primary fw-bold">Rp {{ number_format($p->price) }}</p>
                        <p class="small text-muted">Penjual: {{ $p->seller->name }}</p>
                        <form action="{{ route('keranjang.tambah') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_produk" value="{{ $p->id }}">
                            <input type="number" name="jumlah" value="1" min="1" class="form-control form-control-sm mb-2">
                            <button class="btn btn-primary btn-sm w-100 rounded-pill">Tambah ke Keranjang</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>