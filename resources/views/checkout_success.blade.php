<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Berhasil - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>body { background: #f4f7fe; font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="d-flex align-items-center" style="min-height: 100vh;">
    <div class="container text-center">
        <div class="card border-0 shadow-sm rounded-4 p-5 mx-auto" style="max-width: 500px;">
            <div class="mb-4"><i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i></div>
            <h2 class="fw-bold text-dark">Pembayaran Berhasil!</h2>
            <p class="text-muted">Terima kasih telah berbelanja. Pesanan Anda <strong>#{{ $orderId }}</strong> sedang diproses ke Penjual.</p>
            <hr>
            <div class="d-grid gap-2">
                <a href="{{ route('pesanan.index') }}" class="btn btn-primary rounded-pill py-2" style="background: #4318FF; border:none;">Lihat Riwayat Pesanan</a>
                <a href="{{ route('marketplace') }}" class="btn btn-light rounded-pill py-2">Kembali Belanja</a>
            </div>
        </div>
    </div>
</body>
</html>