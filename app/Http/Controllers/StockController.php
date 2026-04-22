<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        return view('stock.index', [
            'products' => Product::with('category')->orderBy('name')->paginate(20),
            'movements' => StockMovement::with(['product', 'user'])->latest()->limit(50)->get(),
        ]);
    }

    public function adjust(Request $request, Product $product)
    {
        $data = $request->validate([
            'movement_type' => ['required', 'in:manual_addition,manual_deduction'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $previous = $product->stock_quantity;
        $newQty = $data['movement_type'] === 'manual_addition'
            ? $previous + (int) $data['quantity']
            : $previous - (int) $data['quantity'];

        if ($newQty < 0) {
            return back()->with('error', 'Stock cannot be negative.');
        }

        $product->update(['stock_quantity' => $newQty]);

        StockMovement::create([
            'product_id' => $product->id,
            'movement_type' => $data['movement_type'],
            'quantity' => $data['quantity'],
            'previous_quantity' => $previous,
            'new_quantity' => $newQty,
            'reason' => $data['reason'] ?? null,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Stock adjusted.');
    }
}
