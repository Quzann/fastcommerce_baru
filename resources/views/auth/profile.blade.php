<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>body { background: #f4f7fe; font-family: 'Poppins', sans-serif; }</style>
</head>
<body>
    <nav class="navbar navbar-dark mb-4 shadow-sm" style="background: linear-gradient(135deg, #4318FF 0%, #868CFF 100%);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ Auth::user()->role == 'penjual' ? route('seller.produk') : route('marketplace') }}">
                ⬅ Kembali
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                            <h4 class="fw-bold mt-2">Pengaturan Akun</h4>
                        </div>
                        
                        @if(session('success')) <div class="alert alert-success rounded-pill text-center">{{ session('success') }}</div> @endif
                        
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="small fw-bold text-muted">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control p-2" value="{{ $user->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold text-muted">Email</label>
                                <input type="email" name="email" class="form-control p-2" value="{{ $user->email }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="small fw-bold text-muted">Tipe Akun</label>
                                <input type="text" class="form-control p-2 bg-light text-uppercase fw-bold text-primary" value="{{ $user->role }}" disabled>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold" style="background: #4318FF; border:none;">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>