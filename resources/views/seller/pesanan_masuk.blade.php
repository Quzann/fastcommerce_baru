<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Masuk - Seller Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f4f7fe; font-family: 'Poppins', sans-serif; }</style>
</head>
<body>
    <nav class="navbar navbar-light bg-white mb-4 shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('seller.produk') }}">⬅ Kembali ke Dashboard</a>
            <span class="fw-bold">Pesanan Masuk</span>
        </div>
    </nav>

    <div class="container">
        <h4 class="fw-bold mb-4">Daftar Transaksi Pelanggan</h4>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="p-3">ID Transaksi</th>
                            <th class="p-3">Nama Pembeli</th>
                            <th class="p-3">Total Belanja</th>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanan as $p)
                        <tr>
                            <td class="p-3 fw-bold">#{{ $p->id }}</td>
                            <td class="p-3">{{ $p->pembeli }}</td>
                            <td class="p-3 fw-bold text-success">Rp {{ number_format($p->total_harga) }}</td>
                            <td class="p-3 text-muted">{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}</td>
                            <td class="p-3"><span class="badge bg-success rounded-pill">Selesai</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center p-5 text-muted">Belum ada pesanan masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>