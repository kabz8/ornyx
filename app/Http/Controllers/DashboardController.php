<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Expense;
use App\Models\Purchase;
use App\Models\Service;
use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Order::query()->whereDate('created_at', now()->toDateString());
        if ($user->role === 'cashier') {
            $query->where('user_id', $user->id);
        }

        $adminStats = null;
        if ($user->role === 'admin') {
            $monthStart = now()->startOfMonth()->toDateString();
            $today = now()->toDateString();
            $salesMonth = (float) Order::whereBetween(\DB::raw('date(created_at)'), [$monthStart, $today])->sum('total_amount');
            $purchasesMonth = (float) Purchase::whereBetween('purchase_date', [$monthStart, $today])->sum('total_cost');
            $expensesMonth = (float) Expense::whereBetween('expense_date', [$monthStart, $today])->sum('amount');

            $adminStats = [
                'monthlySales' => $salesMonth,
                'monthlyPurchases' => $purchasesMonth,
                'monthlyExpenses' => $expensesMonth,
                'monthlyNetProfit' => $salesMonth - $purchasesMonth - $expensesMonth,
                'servicesCount' => (int) Service::where('is_active', true)->count(),
                'invoicesCount' => (int) Invoice::count(),
                'customersCount' => (int) Customer::count(),
                'suppliersCount' => (int) Supplier::count(),
            ];
        }

        return view('dashboard.index', [
            'todaySales' => (float) $query->sum('total_amount'),
            'todayOrders' => (int) $query->count(),
            'recentOrders' => Order::with('user')->latest()->limit(8)->get(),
            'lowStockProducts' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->limit(10)->get(),
            'topProducts' => Product::withSum('orderItems', 'quantity')->orderByDesc('order_items_sum_quantity')->limit(5)->get(),
            'adminStats' => $adminStats,
        ]);
    }
}
