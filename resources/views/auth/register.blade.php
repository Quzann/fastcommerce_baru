<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f4f7fe; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; padding: 20px 0; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 450px; }
        .btn-primary { background: linear-gradient(135deg, #4318FF 0%, #868CFF 100%); border: none; }
        .btn-primary:hover { box-shadow: 0 5px 15px rgba(67, 24, 255, 0.2); transform: translateY(-2px); transition: 0.3s; }
    </style>
</head>
<body>
    <div class="card p-4 mx-3">
        <h3 class="fw-bold text-center mb-4 text-dark">Daftar Akun</h3>
        
        @if($errors->any())
            <div class="alert alert-danger small p-2">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="small fw-bold text-muted">Nama Lengkap</label>
                <input type="text" name="name" class="form-control p-2" required placeholder="Nama Anda">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-muted">Email</label>
                <input type="email" name="email" class="form-control p-2" required placeholder="email@contoh.com">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-muted">Password</label>
                <input type="password" name="password" class="form-control p-2" required placeholder="Minimal 6 karakter">
            </div>
            <div class="mb-4">
                <label class="small fw-bold text-muted">Daftar Sebagai</label>
                <select name="role" class="form-select p-2" required>
                    <option value="pembeli">🛍️ Pembeli (Ingin Belanja)</option>
                    <option value="penjual">🏪 Penjual (Ingin Buka Toko)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-bold">Daftar Sekarang</button>
            <p class="text-center mt-4 small text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #4318FF;">Masuk</a></p>
        </form>
    </div>
</body>
</html>