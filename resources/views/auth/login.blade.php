<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f4f7fe; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
        .btn-primary { background: linear-gradient(135deg, #4318FF 0%, #868CFF 100%); border: none; }
        .btn-primary:hover { box-shadow: 0 5px 15px rgba(67, 24, 255, 0.2); transform: translateY(-2px); transition: 0.3s; }
    </style>
</head>
<body>
    <div class="card p-4 mx-3">
        <h3 class="fw-bold text-center mb-4 text-dark">Masuk</h3>
        
        @if(session('success'))
            <div class="alert alert-success small p-2 text-center">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger small p-2 text-center">{{ session('error') }}</div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="small fw-bold text-muted">Email</label>
                <input type="email" name="email" class="form-control p-2" required placeholder="Masukkan email">
            </div>
            <div class="mb-4">
                <label class="small fw-bold text-muted">Password</label>
                <input type="password" name="password" class="form-control p-2" required placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-bold">Masuk Sekarang</button>
            <p class="text-center mt-4 small text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #4318FF;">Daftar di sini</a></p>
        </form>
    </div>
</body>
</html>