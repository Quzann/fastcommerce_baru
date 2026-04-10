<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Saya - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f4f7fe; font-family: 'Poppins', sans-serif; }</style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('marketplace') }}">⬅ Kembali ke Toko</a>
        </div>
    </nav>

    <div class="container">
        <h3 class="fw-bold mb-4">📦 Riwayat Pesanan Saya</h3>
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        
        <div class="row">
            @forelse($pesanan as $p)
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm rounded-4 border-start border-success border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">ID Transaksi: #{{ $p->id }}</span>
                            <span class="badge bg-success rounded-pill text-uppercase">{{ $p->status }}</span>
                        </div>
                        <h5 class="fw-bold">Total Pembayaran: Rp {{ number_format($p->total_harga) }}</h5>
                        <p class="mb-0 text-muted small">Tanggal: {{ \Carbon\Carbon::parse($p->created_at)->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada transaksi.</p>
            </div>
            @endforelse
        </div>
    </div>
</body>
</html>