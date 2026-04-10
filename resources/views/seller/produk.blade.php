<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Hub 2026 - FastCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #09090b;
            --surface: rgba(255, 255, 255, 0.04);
            --surface-hover: rgba(255, 255, 255, 0.08);
            --border: rgba(255, 255, 255, 0.15); /* Border diterangkan sedikit */
            --accent: #6366f1;
            --accent-glow: rgba(99, 102, 241, 0.4);
            --text-main: #ffffff; /* Putih murni */
        }

        body { 
            background-color: var(--bg-dark); 
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif; 
            min-height: 100vh;
            background-image: radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.15), transparent 50%);
        }

        .bento-card {
            background: var(--surface);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 28px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
        }

        .bento-card:hover {
            background: var(--surface-hover);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -10px var(--accent-glow);
        }

        .text-gradient {
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-modern {
            background: var(--text-main);
            color: var(--bg-dark);
            border-radius: 50px;
            font-weight: 700;
            padding: 12px 28px;
            border: none;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.1); /* Diterangkan sedikit */
            color: var(--text-main);
            border: 1px solid var(--border);
            border-radius: 50px;
            transition: 0.3s;
        }
        
        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        /* Table 2026 Style Fix - Semua Teks Putih */
        .table-dark-glass, 
        .table-dark-glass tr, 
        .table-dark-glass th, 
        .table-dark-glass td { 
            background-color: transparent !important; 
            color: #ffffff !important; 
        }
        .table-dark-glass th { 
            border-bottom: 1px solid var(--border); 
            color: rgba(255, 255, 255, 0.8) !important; /* Putih transparan */
            font-size: 0.8rem; 
            text-transform: uppercase; 
            padding-bottom: 15px;
        }
        .table-dark-glass td { 
            border-bottom: 1px solid var(--border); 
            padding: 18px 0; 
            vertical-align: middle; 
        }
        
        .modal-content { background: #18181b; border: 1px solid var(--border); border-radius: 28px; color: white; }
        .form-control { background: rgba(0,0,0,0.3) !important; border: 1px solid var(--border) !important; color: white !important; border-radius: 16px; }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.5); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <span class="badge rounded-pill mb-2" style="background: rgba(99, 102, 241, 0.2); color: #818cf8; border: 1px solid rgba(99,102,241,0.3);">
                <i class="bi bi-stars"></i> Workspace Penjual
            </span>
            <h2 class="fw-bold mb-0 text-white" style="font-size: 2.5rem;">Halo, <span class="text-gradient">{{ Auth::user()->name }}</span></h2>
        </div>
        <div class="d-flex gap-3">
            <a href="{{ route('profile') }}" class="btn btn-glass px-4 fw-medium"><i class="bi bi-person me-2"></i>Profil</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf <button class="btn btn-glass text-danger px-4"><i class="bi bi-power"></i></button>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="bento-card h-100 d-flex flex-column justify-content-center" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), transparent);">
                <div class="d-flex justify-content-between mb-4">
                    <div class="p-3 rounded-circle" style="background: rgba(99, 102, 241, 0.2); color: #818cf8;"><i class="bi bi-wallet2 fs-4"></i></div>
                    <span class="text-success small fw-bold"><i class="bi bi-arrow-up-right"></i> Real-time</span>
                </div>
                <p class="text-white opacity-75 mb-1 fw-medium">Total Pendapatan Bersih</p>
                <h1 class="fw-bold mb-0 text-white" style="font-size: 3.5rem;">Rp {{ number_format($stats['pendapatan']) }}</h1>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex flex-column gap-4 h-100">
                <div class="bento-card flex-grow-1">
                    <p class="text-white opacity-75 mb-2 small fw-bold text-uppercase">Produk Aktif</p>
                    <h2 class="fw-bold mb-0 text-white">{{ $stats['total'] }} <span class="fs-6 text-white opacity-50 fw-normal">Item di Etalase</span></h2>
                </div>
                <div class="bento-card flex-grow-1" style="{{ ($stats['habis'] + $stats['menipis'] > 0) ? 'border-color: rgba(239, 68, 68, 0.3);' : '' }}">
                    <p class="text-white opacity-75 mb-2 small fw-bold text-uppercase">Status Stok</p>
                    <h2 class="fw-bold mb-0 {{ ($stats['habis'] + $stats['menipis'] > 0) ? 'text-danger' : 'text-success' }}">
                        {{ $stats['habis'] + $stats['menipis'] }} <span class="fs-6 text-white opacity-50 fw-normal">Perlu Restock</span>
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <div class="bento-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0 text-white">Inventaris Digital</h4>
            <div class="d-flex gap-3">
                <a href="{{ route('seller.pesanan') }}" class="btn btn-glass px-4 fw-medium"><i class="bi bi-bell me-2"></i>Pesanan</a>
                <button class="btn btn-modern px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Produk
                </button>
            </div>
        </div>
        
        <div class="table-responsive mt-3">
            <table class="table table-borderless table-dark-glass w-100">
                <thead>
                    <tr>
                        <th class="text-white">Produk</th>
                        <th class="text-white">Harga</th>
                        <th class="text-white">Stok</th>
                        <th class="text-white">Kategori</th>
                        <th class="text-end text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produks as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-4 bg-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border: 1px solid var(--border);">
                                    <i class="bi bi-box text-white opacity-75"></i>
                                </div>
                                <span class="fw-bold text-white">{{ $p->name }}</span>
                            </div>
                        </td>
                        <td class="fw-bold text-white">Rp {{ number_format($p->price) }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $p->stock <= 5 ? 'bg-danger text-white' : 'bg-success text-white' }} bg-opacity-50 px-3 py-2">
                                {{ $p->stock }} Unit
                            </span>
                        </td>
                        <td class="text-white opacity-75">{{ $p->category }}</td>
                        <td class="text-end">
                            <form action="{{ route('seller.produk.hapus', $p->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-glass text-danger rounded-circle p-2"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-2">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold text-white mb-0">Rilis Produk Baru</h5>
                <button type="button" class="btn-close btn-close-white opacity-50" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('seller.produk.tambah') }}" method="POST">
                @csrf
                <div class="modal-body pt-4">
                    <label class="text-white opacity-75 small fw-bold mb-2">Nama Produk</label>
                    <input type="text" name="name" class="form-control mb-3 text-white" required placeholder="Contoh: Nasi Ketan">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="text-white opacity-75 small fw-bold mb-2">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control text-white" required placeholder="12000">
                        </div>
                        <div class="col-6">
                            <label class="text-white opacity-75 small fw-bold mb-2">Stok Awal</label>
                            <input type="number" name="stock" class="form-control text-white" required placeholder="10">
                        </div>
                    </div>
                    
                    <label class="text-white opacity-75 small fw-bold mb-2">Kategori</label>
                    <input type="text" name="category" class="form-control mb-4 text-white" required placeholder="Makanan, Minuman, dll">
                    
                    <button type="submit" class="btn btn-modern w-100 py-2">Deploy Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>