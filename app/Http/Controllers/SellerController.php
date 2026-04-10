<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\{DB, Auth};

class SellerController extends Controller
{
    public function kelolaProduk()
    {
        $myId = Auth::id();
        $produks = Product::where('user_id', $myId)->latest()->get();
        
        // HITUNG PENDAPATAN (Hanya menjumlahkan uang dari seller_id milik saya)
        $pendapatanSaya = DB::table('transactions')
            ->where('seller_id', $myId)
            ->sum('total_harga');

        $stats = [
            'total' => $produks->count(),
            'menipis' => $produks->where('stock', '<=', 5)->where('stock', '>', 0)->count(),
            'habis' => $produks->where('stock', 0)->count(),
            'pendapatan' => $pendapatanSaya
        ];

        return view('seller.produk', compact('produks', 'stats'));
    }

    public function pesananMasuk()
    {
        // Cek siapa saja yang sudah membeli barang si penjual
        $pesanan = DB::table('transactions')
            ->join('users', 'transactions.user_id', '=', 'users.id')
            ->where('transactions.seller_id', Auth::id())
            ->select('transactions.*', 'users.name as pembeli')
            ->latest()
            ->get();

        return view('seller.pesanan_masuk', compact('pesanan'));
    }

    public function tambahProduk(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category' => 'required',
            'stock' => 'required|numeric'
        ]);

        Product::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'stock' => $request->stock
        ]);
        
        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function hapusProduk($id)
    {
        Product::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Produk dihapus.');
    }
}