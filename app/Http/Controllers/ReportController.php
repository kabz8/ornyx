<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Service;
use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $from = request('from', now()->toDateString());
        $to = request('to', now()->toDateString());

        $base = Order::whereBetween(DB::raw('date(created_at)'), [$from, $to]);
        $expenses = Expense::whereBetween('expense_date', [$from, $to]);
        $purchases = Purchase::whereBetween('purchase_date', [$from, $to]);
        $totalSales = (clone $base)->sum('total_amount');
        $totalExpenses = (clone $expenses)->sum('amount');
        $totalPurchases = (clone $purchases)->sum('total_cost');
        $grossProfit = $totalSales - $totalPurchases;
        $netProfit = $grossProfit - $totalExpenses;

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'totalSales' => $totalSales,
            'totalExpenses' => $totalExpenses,
            'totalPurchases' => $totalPurchases,
            'grossProfit' => $grossProfit,
            'netProfit' => $netProfit,
            'ordersCount' => (clone $base)->count(),
            'paymentSummary' => (clone $base)->select('payment_method', DB::raw('count(*) as cnt'), DB::raw('sum(total_amount) as amount'))->groupBy('payment_method')->get(),
            'topProducts' => Product::withSum('orderItems', 'quantity')->orderByDesc('order_items_sum_quantity')->limit(10)->get(),
            'lowStock' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->orderBy('stock_quantity')->get(),
            'servicesCount' => (int) Service::where('is_active', true)->count(),
            'invoicesCount' => (int) Invoice::count(),
            'customersCount' => (int) Customer::count(),
            'suppliersCount' => (int) Supplier::count(),
        ]);
    }
}
