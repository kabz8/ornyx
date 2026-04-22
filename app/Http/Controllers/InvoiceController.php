<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        return view('invoices.index', ['invoices' => Invoice::with('customer')->latest()->paginate(20)]);
    }

    public function create()
    {
        return redirect()->route('invoices.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:pending,paid,overdue,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['invoice_number'] = 'INV-' . str_pad((string) ((int) Invoice::max('id') + 1), 6, '0', STR_PAD_LEFT);
        Invoice::create($data);

        return redirect()->route('invoices.index')->with('success', 'Invoice created.');
    }

    public function edit(Invoice $invoice)
    {
        return redirect()->route('invoices.index');
    }

    public function update(Request $request, Invoice $invoice)
    {
        return redirect()->route('invoices.index');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return back()->with('success', 'Invoice deleted.');
    }
}
