<?php

namespace App\Http\Controllers;

use App\Http\Requests\PosCheckoutRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderCheckoutService;

class PosController extends Controller
{
    public function index()
    {
        return view('pos.index', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'products' => Product::with('category')->where('is_active', true)->where('stock_quantity', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function checkout(PosCheckoutRequest $request, OrderCheckoutService $service)
    {
        $order = $service->process($request->validated(), auth()->id());

        return redirect()->route('orders.receipt', $order)->with('success', 'Order created successfully.');
    }
}
