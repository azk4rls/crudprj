<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    /**
     * Membuat pesanan baru dan mengurangi stok.
     */
    public function store(Request $request, Produk $produk): RedirectResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = $request->input('quantity');

        // Pastikan stok mencukupi
        if ($produk->stok < $quantity) {
            return redirect()->back()->with('error', 'Maaf, stok produk tidak mencukupi.');
        }

        // Buat catatan pesanan
        Order::create([
            'user_id' => Auth::id(),
            'produk_id' => $produk->id,
            'quantity' => $quantity,
        ]);

        // Kurangi stok produk sesuai kuantitas
        $produk->decrement('stok', $quantity);

        return redirect()->back()->with('success', 'Produk berhasil dipesan!');
    }

    /**
     * Membatalkan pesanan dan mengembalikan stok.
     */
    public function cancel(Produk $produk): RedirectResponse
    {
        // Cari pesanan yang sesuai
        $order = Order::where('user_id', Auth::id())
                      ->where('produk_id', $produk->id)
                      ->first();

        if ($order) {
            $quantityToRestore = $order->quantity;
            
            // Hapus catatan pesanan
            $order->delete();
            
            // Kembalikan stok produk sesuai kuantitas pesanan
            $produk->increment('stok', $quantityToRestore);
            
            return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
        }

        return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
    }
}