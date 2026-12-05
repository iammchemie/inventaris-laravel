<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalItems = Item::count();
        $totalStock = Item::sum('stock');
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();
        $lowStockCount = Item::whereColumn('stock', '<=', 'min_stock')->count();
        $stockValue = (float) DB::table('items')->sum(DB::raw('stock * price'));

        $lowStockItems = Item::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentTransactions = StockTransaction::with(['item', 'user'])
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalStock',
            'totalCategories',
            'totalSuppliers',
            'lowStockCount',
            'stockValue',
            'lowStockItems',
            'recentTransactions'
        ));
    }
}
