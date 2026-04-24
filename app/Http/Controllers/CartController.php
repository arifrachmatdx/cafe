<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $cartSummary = $this->getCartSummary($cart);

        return view('pages.cart', compact('cart', 'cartSummary'));
    }

    public function add(Request $request, Menu $menu): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity']++;
        } else {
            $cart[$menu->id] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => (float) $menu->price,
                'image' => $menu->image,
                'quantity' => 1,
            ];
        }

        $cart[$menu->id]['subtotal'] = $cart[$menu->id]['price'] * $cart[$menu->id]['quantity'];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$menu->id])) {
            return redirect()->back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $cart[$menu->id]['quantity'] = (int) $request->quantity;
        $cart[$menu->id]['subtotal'] = $cart[$menu->id]['price'] * $cart[$menu->id]['quantity'];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(Menu $menu): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            unset($cart[$menu->id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Keranjang dikosongkan.');
    }

    private function getCartSummary(array $cart): array
    {
        $totalItems = 0;
        $totalPrice = 0;

        foreach ($cart as $item) {
            $totalItems += $item['quantity'];
            $totalPrice += $item['subtotal'];
        }

        return [
            'total_items' => $totalItems,
            'total_price' => $totalPrice,
        ];
    }
}