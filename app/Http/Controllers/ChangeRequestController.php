<?php

namespace App\Http\Controllers;

use App\Models\ChangeRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChangeRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('change-requests.admin');
        }

        ChangeRequest::where('requested_by', $user->id)
            ->whereIn('status', ['approved', 'rejected'])
            ->whereNull('requester_seen_at')
            ->update(['requester_seen_at' => now()]);

        return view('change_requests.index', [
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'requests' => ChangeRequest::with(['product', 'reviewer'])
                ->where('requested_by', $user->id)
                ->latest()
                ->paginate(15),
        ]);
    }

    public function storePriceUpdate(Request $request)
    {
        $this->ensureRequester();

        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'requested_price' => ['required', 'numeric', 'min:0'],
            'request_note' => ['nullable', 'string', 'max:500'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        ChangeRequest::create([
            'requested_by' => auth()->id(),
            'type' => 'price_update',
            'target_type' => 'product',
            'target_id' => $product->id,
            'payload' => [
                'current_price' => (float) $product->price,
                'requested_price' => (float) $data['requested_price'],
            ],
            'request_note' => $data['request_note'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Price change request submitted for admin approval.');
    }

    public function storeStockAdjustment(Request $request)
    {
        $this->ensureRequester();

        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'movement_type' => ['required', 'in:manual_addition,manual_deduction'],
            'quantity' => ['required', 'integer', 'min:1'],
            'request_note' => ['nullable', 'string', 'max:500'],
        ]);

        ChangeRequest::create([
            'requested_by' => auth()->id(),
            'type' => 'stock_adjustment',
            'target_type' => 'product',
            'target_id' => (int) $data['product_id'],
            'payload' => [
                'movement_type' => $data['movement_type'],
                'quantity' => (int) $data['quantity'],
            ],
            'request_note' => $data['request_note'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Stock adjustment request submitted for admin approval.');
    }

    public function adminIndex()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('change_requests.admin', [
            'pendingRequests' => ChangeRequest::with(['product', 'requester'])
                ->where('status', 'pending')
                ->latest()
                ->paginate(20),
            'recentReviewed' => ChangeRequest::with(['product', 'requester', 'reviewer'])
                ->whereIn('status', ['approved', 'rejected'])
                ->latest()
                ->limit(20)
                ->get(),
        ]);
    }

    public function approve(Request $request, ChangeRequest $changeRequest)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($changeRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $reviewData = $request->validate([
            'review_note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($changeRequest, $reviewData) {
            $product = Product::findOrFail($changeRequest->target_id);

            if ($changeRequest->type === 'price_update') {
                $product->update([
                    'price' => (float) ($changeRequest->payload['requested_price'] ?? $product->price),
                ]);
            }

            if ($changeRequest->type === 'stock_adjustment') {
                $movementType = $changeRequest->payload['movement_type'] ?? 'manual_addition';
                $quantity = (int) ($changeRequest->payload['quantity'] ?? 0);
                $previous = (int) $product->stock_quantity;

                $newQty = $movementType === 'manual_addition'
                    ? $previous + $quantity
                    : $previous - $quantity;

                if ($newQty < 0) {
                    throw new \RuntimeException('Cannot approve request: stock would become negative.');
                }

                $product->update(['stock_quantity' => $newQty]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'movement_type' => $movementType,
                    'quantity' => $quantity,
                    'previous_quantity' => $previous,
                    'new_quantity' => $newQty,
                    'reason' => 'Approved request #'.$changeRequest->id.' by '.auth()->user()->name,
                    'user_id' => auth()->id(),
                ]);
            }

            $changeRequest->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'review_note' => $reviewData['review_note'] ?? null,
                'reviewed_at' => now(),
                'requester_seen_at' => null,
            ]);
        });

        return back()->with('success', 'Request approved and applied.');
    }

    public function reject(Request $request, ChangeRequest $changeRequest)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($changeRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $reviewData = $request->validate([
            'review_note' => ['nullable', 'string', 'max:500'],
        ]);

        $changeRequest->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'review_note' => $reviewData['review_note'] ?? null,
            'reviewed_at' => now(),
            'requester_seen_at' => null,
        ]);

        return back()->with('success', 'Request rejected.');
    }

    private function ensureRequester(): void
    {
        abort_unless(in_array(auth()->user()->role, ['cashier', 'waiter'], true), 403);
    }
}

