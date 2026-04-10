<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth};
use App\Models\Product;

class CartController extends Controller
{
    public function index() {
        $carts = DB::table('carts')->join('products', 'carts.product_id', '=', 'products.id')->where('carts.user_id', Auth::id())->select('carts.id as cart_id', 'carts.jumlah', 'products.name', 'products.price')->get();
        return view('keranjang', compact('carts'));
    }

    public function tambah(Request $request) {
        $product = Product::find($request->id_produk);
        if (!$product || $product->stock < $request->jumlah) return back()->with('error', 'Stok tidak cukup!');
        DB::transaction(function () use ($request, $product) {
            $product->decrement('stock', $request->jumlah);
            $existing = DB::table('carts')->where('user_id', Auth::id())->where('product_id', $request->id_produk)->first();
            if ($existing) DB::table('carts')->where('id', $existing->id)->increment('jumlah', $request->jumlah);
            else DB::table('carts')->insert(['user_id' => Auth::id(), 'product_id' => $request->id_produk, 'jumlah' => $request->jumlah, 'created_at' => now(), 'updated_at' => now()]);
        });
        return back()->with('success', 'Masuk keranjang!');
    }

    public function hapus($id) {
        $cart = DB::table('carts')->where('id', $id)->where('user_id', Auth::id())->first();
        if($cart) { Product::where('id', $cart->product_id)->increment('stock', $cart->jumlah); DB::table('carts')->where('id', $id)->delete(); }
        return back();
    }

    // --- FITUR HALAMAN SUKSES ---
    public function checkout() {
        $cartItems = DB::table('carts')->join('products', 'carts.product_id', '=', 'products.id')->where('carts.user_id', Auth::id())->select('carts.*', 'products.price', 'products.user_id as seller_id')->get();
        if ($cartItems->isEmpty()) return back();

        $orderId = rand(100000, 999999); // Generate ID Invoice Unik

        DB::transaction(function () use ($cartItems) {
            foreach ($cartItems as $item) {
                DB::table('transactions')->insert(['user_id' => Auth::id(), 'seller_id' => $item->seller_id, 'total_harga' => $item->price * $item->jumlah, 'status' => 'selesai', 'created_at' => now(), 'updated_at' => now()]);
            }
            DB::table('carts')->where('user_id', Auth::id())->delete();
        });

        return view('checkout_success', compact('orderId'));
    }
}