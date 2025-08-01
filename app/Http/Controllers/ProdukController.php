<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    public function index(): View
    {
        $produks = Produk::latest()->paginate(5);
        return view('produk.index', compact('produks'));
    }

    public function create(): View
    {
        return view('produk.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('produk-images', 'public');
            $input['image'] = $path;
        }

        Produk::create($input);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk): View
    {
        $userOrder = null;
        if (Auth::check()) {
            $userOrder = Order::where('user_id', Auth::id())
                            ->where('produk_id', $produk->id)
                            ->first();
        }

        return view('produk.show', compact('produk', 'userOrder'));
    }

    public function edit(Produk $produk): View
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
        ]);

        if ($request->hasFile('image')) {
            $request->validate(['image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048']);

            if ($produk->image) {
                Storage::disk('public')->delete($produk->image);
            }
            
            $path = $request->file('image')->store('produk-images', 'public');
            $validatedData['image'] = $path;
        }

        $produk->update($validatedData);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->image) {
            Storage::disk('public')->delete($produk->image);
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}