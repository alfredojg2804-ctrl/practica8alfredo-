<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the cart contents (JSON for AJAX).
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'cart' => $cart,
            'total' => number_format($total, 2),
            'count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }

    /**
     * Add a product to the cart.
     */
    public function add($productId)
    {
        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image ? asset('storage/' . $product->image) : null
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'message' => 'Producto añadido al carrito',
            'count' => array_sum(array_column($cart, 'quantity')),
            'cart' => $cart
        ]);
    }

    /**
     * Update product quantity in the cart.
     */
    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'message' => 'Cantidad actualizada',
            'count' => array_sum(array_column($cart, 'quantity')),
            'total' => number_format($total, 2),
            'cart' => $cart
        ]);
    }

    /**
     * Remove a product from the cart.
     */
    public function remove($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'message' => 'Producto eliminado',
            'count' => array_sum(array_column($cart, 'quantity')),
            'total' => number_format($total, 2),
            'cart' => $cart
        ]);
    }
}
