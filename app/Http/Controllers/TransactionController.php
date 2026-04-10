<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\{DB, Auth};

class TransactionController extends Controller
{
    public function index()
    {
        $pesanan = DB::table('transactions')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
            
        return view('pesanan', compact('pesanan'));
    }
}