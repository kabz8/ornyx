<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        return view('purchases.index', ['purchases' => Purchase::with('supplier')->latest()->paginate(20)]);
    }

    public function create()
    {
        return redirect()->route('purchases.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['total_cost'] = $data['quantity'] * $data['unit_cost'];

        Purchase::create($data);
        return redirect()->route('purchases.index')->with('success', 'Purchase recorded.');
    }

    public function edit(Purchase $purchase)
    {
        return redirect()->route('purchases.index');
    }

    public function update(Request $request, Purchase $purchase)
    {
        return redirect()->route('purchases.index');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return back()->with('success', 'Purchase deleted.');
    }
}
