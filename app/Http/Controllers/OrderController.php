<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')
            ->when(request('from'), fn($q) => $q->whereDate('created_at', '>=', request('from')))
            ->when(request('to'), fn($q) => $q->whereDate('created_at', '<=', request('to')))
            ->when(request('payment_method'), fn($q) => $q->where('payment_method', request('payment_method')))
            ->when(request('cashier'), fn($q) => $q->where('user_id', request('cashier')))
            ->when(auth()->user()->role === 'cashier', fn($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->paginate(20);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if (auth()->user()->role === 'cashier' && $order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('orders.show', [
            'order' => $order->load(['items', 'user']),
        ]);
    }

    public function receipt(Order $order)
    {
        if (auth()->user()->role === 'cashier' && $order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('orders.receipt', ['order' => $order->load(['items', 'user'])]);
    }
}
