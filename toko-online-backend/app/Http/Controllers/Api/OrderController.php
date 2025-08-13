<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()
                         ->orders()
                         ->with('items.product')
                         ->orderBy('created_at', 'desc')
                         ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    public function show(Request $request, Order $order)
    {
        // Check if order belongs to authenticated user
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $order->load('items.product');

        return response()->json([
            'success' => true,
            'data' => ['order' => $order]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'billing_address' => 'required|array',
            'billing_address.name' => 'required|string',
            'billing_address.email' => 'required|email',
            'billing_address.phone' => 'required|string',
            'billing_address.address' => 'required|string',
            'billing_address.city' => 'required|string',
            'billing_address.state' => 'required|string',
            'billing_address.zip_code' => 'required|string',
            'shipping_address' => 'nullable|array',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->current_price;
            });

            $taxAmount = $subtotal * 0.11; // 11% PPN
            $shippingAmount = 15000; // Fixed shipping cost
            $totalAmount = $subtotal + $taxAmount + $shippingAmount;

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'shipping_amount' => $shippingAmount,
                'total_amount' => $totalAmount,
                'billing_address' => $request->billing_address,
                'shipping_address' => $request->shipping_address ?: $request->billing_address,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
            ]);

            // ✅ BAGIAN YANG HILANG - Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku,
                    'product_price' => $cartItem->product->current_price,
                    'quantity' => $cartItem->quantity,
                    'total' => $cartItem->quantity * $cartItem->product->current_price,
                ]);

                // Update product stock
                $cartItem->product->decrement('stock_quantity', $cartItem->quantity);
            }

            // Clear cart
            $user->cartItems()->delete();

            // ✅ YANG HILANG - Commit transaction
            DB::commit();

            $order->load('items.product');

            // ✅ YANG HILANG - Return response
            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => ['order' => $order]
            ], 201);

        } catch (\Exception $e) {
            // ✅ YANG HILANG - Catch block
            DB::rollback();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order',
                'error' => $e->getMessage()
            ], 500);
        }
    } // ✅ TUTUP method store()

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        $order->update([
            'status' => $request->status,
            'shipped_at' => $request->status === 'shipped' ? now() : $order->shipped_at,
            'delivered_at' => $request->status === 'delivered' ? now() : $order->delivered_at,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated',
            'data' => ['order' => $order]
        ]);
    }
} // ✅ TUTUP class OrderController