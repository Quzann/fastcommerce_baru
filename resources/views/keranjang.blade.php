<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>body { background: #f4f7fe; font-family: 'Poppins', sans-serif; }</style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('marketplace') }}">⬅ Kembali ke Toko</a>
        </div>
    </nav>

    <div class="container">
        <h3 class="fw-bold mb-4">🛒 Keranjang Belanja</h3>
        
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                @if($carts->isEmpty())
                    <div class="text-center py-5">
                        <h5 class="text-muted">Keranjang masih kosong nih.</h5>
                        <a href="{{ route('marketplace') }}" class="btn btn-primary mt-3 rounded-pill">Belanja Sekarang</a>
                    </div>
                @else
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Batal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalSemua = 0; @endphp
                            @foreach($carts as $c)
                            @php $subtotal = $c->price * $c->jumlah; $totalSemua += $subtotal; @endphp
                            <tr>
                                <td class="fw-bold">{{ $c->name }}</td>
                                <td>Rp {{ number_format($c->price) }}</td>
                                <td>{{ $c->jumlah }}</td>
                                <td class="fw-bold text-primary">Rp {{ number_format($subtotal) }}</td>
                                <td>
                                    <form action="{{ route('keranjang.hapus', $c->cart_id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-danger rounded-circle"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-4">
                        <h4 class="fw-bold mb-0">Total: <span class="text-primary">Rp {{ number_format($totalSemua) }}</span></h4>
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success px-5 py-2 rounded-pill fw-bold text-uppercase shadow-sm">
                                <i class="bi bi-check-circle me-2"></i> Checkout Sekarang
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>