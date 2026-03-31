<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getCart(): array
    {
        $cart = session()->get('cart', []);
        if (!is_array($cart)) {
            return [];
        }

        return $cart;
    }

    private function setCart(array $cart): void
    {
        // Session store expects a plain array.
        session()->put('cart', $cart);
    }

    public function index()
    {
        $cart = $this->getCart();
        $items = [];
        $total = 0.0;

        $productIds = array_map('intval', array_keys($cart));
        $productsById = Product::query()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        foreach ($cart as $productId => $qty) {
            $product = $productsById->get((int) $productId);
            if (!$product) {
                continue;
            }

            $qty = (int) $qty;
            if ($qty <= 0) {
                continue;
            }

            $lineSubtotal = (float) $product->price * $qty;

            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'unit_price' => (float) $product->price,
                'line_subtotal' => $lineSubtotal,
            ];

            $total += $lineSubtotal;
        }

        $cartCount = array_sum(array_map('intval', array_values($cart)));

        return view('store.cart.index', [
            'items' => $items,
            'cartTotal' => $total,
            'cartCount' => $cartCount,
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::find($data['product_id']);
        if (!$product) {
            return response()->json([
                'ok' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        $qtyToAdd = isset($data['quantity']) ? (int) $data['quantity'] : 1;

        $cart = $this->getCart();
        $productId = (int) $product->id;
        $cart[$productId] = (int) ($cart[$productId] ?? 0) + $qtyToAdd;
        $cart[$productId] = max(1, min(99, (int) $cart[$productId]));

        $this->setCart($cart);

        $cartCount = array_sum(array_map('intval', array_values($cart)));
        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'cart_count' => $cartCount,
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['integer', 'min:1', 'max:99'],
        ]);

        $cart = $this->getCart();

        foreach ($data['quantities'] as $productId => $qty) {
            $productId = (int) $productId;
            $qty = (int) $qty;

            $product = Product::find($productId);
            if (!$product || $qty <= 0) {
                unset($cart[$productId]);
                continue;
            }

            $cart[$productId] = $qty;
        }

        $this->setCart($cart);

        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->getCart();
        $productId = (int) $data['product_id'];

        unset($cart[$productId]);
        $this->setCart($cart);

        // Recompute totals for JS.
        $productIds = array_map('intval', array_keys($cart));
        $productsById = Product::query()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $total = 0.0;
        foreach ($cart as $pid => $qty) {
            $product = $productsById->get((int) $pid);
            if (!$product) {
                continue;
            }
            $qty = (int) $qty;
            if ($qty <= 0) {
                continue;
            }
            $total += (float) $product->price * $qty;
        }

        $cartCount = array_sum(array_map('intval', array_values($cart)));

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'cart_count' => $cartCount,
                'cart_total' => $total,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}

