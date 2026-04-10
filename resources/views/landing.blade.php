<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FastCommerce - Mulai Perjalanan Bisnismu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fe; overflow-x: hidden; }
        .navbar-landing { background: transparent; padding: 20px 0; position: absolute; width: 100%; z-index: 10; }
        .hero-section { min-height: 100vh; background: linear-gradient(135deg, #e0e5ff 0%, #ffffff 100%); display: flex; align-items: center; position: relative; }
        .hero-badge { background: rgba(67, 24, 255, 0.1); color: #4318FF; padding: 8px 16px; border-radius: 50px; font-weight: 600; font-size: 0.9rem; display: inline-block; margin-bottom: 20px; }
        .hero-title { font-size: 3.5rem; font-weight: 800; color: #1e293b; line-height: 1.2; letter-spacing: -1px; }
        .text-gradient { background: linear-gradient(135deg, #4318FF 0%, #868CFF 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .btn-hero-primary { background: linear-gradient(135deg, #4318FF 0%, #868CFF 100%); color: white; padding: 15px 35px; border-radius: 50px; font-weight: 600; transition: transform 0.3s, box-shadow 0.3s; border: none; text-decoration: none; display: inline-block;}
        .btn-hero-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(67, 24, 255, 0.2); color: white; }
        .btn-hero-outline { background: white; color: #4318FF; padding: 15px 35px; border-radius: 50px; font-weight: 600; transition: all 0.3s; border: 2px solid #e0e5ff; text-decoration: none; display: inline-block;}
        .btn-hero-outline:hover { border-color: #4318FF; color: #4318FF; transform: translateY(-3px); }
        .floating-img { animation: float 6s ease-in-out infinite; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.1)); max-width: 100%; }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }
        .feature-card { background: white; border-radius: 20px; padding: 30px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: 0.3s; }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(67, 24, 255, 0.08); }
        .icon-box { width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-landing">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 text-dark" href="{{ route('landing') }}">
                <i class="bi bi-rocket-takeoff-fill text-warning me-2"></i>FastCommerce
            </a>
            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-hero-primary px-4 py-2">Masuk / Daftar</a>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 pt-5 pt-lg-0 mt-5 mt-lg-0">
                    <div class="hero-badge">🌟 #1 Ekosistem Digital Masa Depan</div>
                    <h1 class="hero-title mb-4">Revolusi <span class="text-gradient">Belanja & Bisnis</span> Digital Anda.</h1>
                    <p class="lead text-secondary mb-5" style="font-size: 1.1rem; line-height: 1.8;">
                        Selamat datang di FastCommerce. Temukan produk berkualitas tinggi atau mulai bangun kerajaan bisnis digital Anda hari ini juga, gratis.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('login') }}" class="btn btn-hero-primary">Mulai Belanja</a>
                        <a href="{{ route('register') }}" class="btn btn-hero-outline">Buka Toko Gratis</a>
                    </div>
                </div>
                
                <div class="col-lg-6 d-none d-lg-block text-center position-relative">
                    <img src="https://illustrations.popsy.co/amber/surreal-hourglass.svg" alt="Illustration" class="floating-img position-relative" style="z-index: 1; width: 90%;">
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white text-center py-4 border-top">
        <p class="text-muted mb-0 small">&copy; 2026 FastCommerce. Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>