<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private function getCart(): array
    {
        $cart = session()->get('cart', []);
        if (!is_array($cart)) {
            return [];
        }
        return $cart;
    }

    public function create()
    {
        $cart = $this->getCart();
        if ($cart === []) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Totals are computed in view too, but we do it here for validation and display.
        $productIds = array_map('intval', array_keys($cart));
        $productsById = Product::query()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $total = 0.0;
        $items = [];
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

        if ($items === []) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('store.checkout.create', [
            'items' => $items,
            'cartTotal' => $total,
        ]);
    }

    public function store(Request $request)
    {
        $cart = $this->getCart();
        if ($cart === []) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'customer_address' => ['required', 'string', 'max:2000'],
        ]);

        $productIds = array_map('intval', array_keys($cart));
        $productsById = Product::query()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0.0;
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

        if ($items === []) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($data, $items, $total) {
            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'customer_address' => $data['customer_address'],
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                /** @var Product $product */
                $product = $item['product'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['line_subtotal'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('order.show', ['order' => $order->id])
            ->with('success', 'Order placed successfully (no payment required).');
    }

    public function showOrder(Order $order)
    {
        $order->load('items.product');

        return view('store.orders.show', [
            'order' => $order,
        ]);
    }
}

