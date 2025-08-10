<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        return view('users.cart', ['cartItems' => $cartItems]);
    }

    public function add(Request $request, Product $product)
    {
        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('product_id', $product->id)
                            ->where('size', $request->input('size'))
                            ->where('color', $request->input('color'))
                            ->first();
        if ($cartItem) {
            $cartItem->quantity++;
            $cartItem->save();
        } else {
            CartItem::create([
                'user_id'    => Auth::id(), 
                'product_id' => $product->id,
                'size'       => $request->input('size'), 
                'color'      => $request->input('color'),
                'quantity'   => 1,
            ]);
        }
        return redirect()->back()->with('success', 'T-Shirt Berhasil Ditambahkan ke Keranjang');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($request->action == 'increase') {
            $cartItem->quantity++;
        } elseif ($request->action == 'decrease') {
            $cartItem->quantity--;
        }

        if ($cartItem->quantity > 0) {
            $cartItem->save();
        } else {
            $cartItem->delete();
        }
        return redirect()->route('cart.index');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $cartItem->delete();
        return redirect()->route('cart.index');
    }
}