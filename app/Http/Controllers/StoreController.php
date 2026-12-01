<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index()
    {
        $items = Item::orderBy('name')->get();
        $cart = session('cart', []);

        return view('store.index', compact('items', 'cart'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
        ]);

        $cart = [];

        foreach ($request->input('items', []) as $id => $data) {
            if (!isset($data['quantity']) || (int) $data['quantity'] < 1) {
                continue;
            }

            $item = Item::find($id);
            if (! $item || ! $item->available) {
                continue;
            }

            $quantity = (int) $data['quantity'];
            if ($quantity > $item->stock) {
                return back()->with('error', $item->name . ' hanya tersisa ' . $item->stock . ' stok.')->withInput();
            }

            $cart[$item->id] = [
                'quantity' => $quantity,
                'name' => $item->name,
                'price' => $item->price,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart')->with('success', 'Barang berhasil dipilih ke keranjang.');
    }

    public function cart()
    {
        $cart = session('cart', []);
        $items = Item::findMany(array_keys($cart))->keyBy('id');

        return view('store.cart', compact('cart', 'items'));
    }

    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('store')->with('error', 'Keranjang masih kosong.');
        }

        $total = 0;
        foreach ($cart as $id => $entry) {
            $item = Item::find($id);
            if (! $item) {
                continue;
            }

            if ($item->stock < $entry['quantity']) {
                return redirect()->route('cart')->with('error', 'Stok ' . $item->name . ' sudah berubah, silakan cek ulang.');
            }

            $total += $item->price * $entry['quantity'];
        }

        foreach ($cart as $id => $entry) {
            $item = Item::find($id);
            $item?->decrement('stock', $entry['quantity']);
        }

        session()->forget('cart');

        return view('store.checkout', compact('cart', 'total'));
    }

    public function owner()
    {
        $items = Item::orderByDesc('available')->orderBy('stock')->get();

        return view('store.owner', compact('items'));
    }
}
