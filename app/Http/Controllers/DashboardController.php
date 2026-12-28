<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->query('month'); // format: YYYY-MM atau null (keseluruhan)
        // $products = Product::orderBy('name')->get();
        $products = Product::orderBy('id', 'asc')->get();

        // Daftar bulan yang tersedia dari data pemasukan & pengeluaran
        $availableMonths = collect()
            ->merge(Income::pluck('income_date')->map(fn($d) => Carbon::parse($d)->format('Y-m')))
            ->merge(Expense::pluck('expense_date')->map(fn($d) => Carbon::parse($d)->format('Y-m')))
            ->unique()
            ->sortDesc()
            ->values();

        // Query base (keseluruhan dulu, filter jika bulan dipilih)
        $incomeQuery = Income::query();
        $expenseQuery = Expense::query();
        $salesQuery = Sale::with('items.product');

        if ($selectedMonth) {
            [$year, $month] = explode('-', $selectedMonth);
            $incomeQuery->whereYear('income_date', $year)->whereMonth('income_date', $month);
            $expenseQuery->whereYear('expense_date', $year)->whereMonth('expense_date', $month);
            $salesQuery->whereYear('created_at', $year)->whereMonth('created_at', $month);
        }

        // Ringkasan Kas (Keseluruhan / Sesuai Bulan)
        $totalIncome = (clone $incomeQuery)->sum('amount');
        $totalExpense = (clone $expenseQuery)->sum('amount');
        $expenseFromSales = (clone $expenseQuery)->where('funding_source', 'today_sales')->sum('amount');
        $expenseFromOther = (clone $expenseQuery)->where('funding_source', 'other')->sum('amount');
        $netCash = $totalIncome - $expenseFromSales;

        // Data terbaru untuk ringkasan
        $recentSales = (clone $salesQuery)->latest()->take(10)->get();
        $recentExpenses = (clone $expenseQuery)->latest('expense_date')->latest('id')->take(10)->get();
        $lowStockProducts = $products->filter(fn($p) => $p->stock <= $p->min_stock);

        // Log Aktivitas Gabungan (Penjualan + Pengeluaran)
        $incomeLogs = (clone $incomeQuery)->get()->map(function ($item) {
            return (object) [
                'date' => Carbon::parse($item->income_date),
                'created_at' => $item->created_at,
                'type' => 'sale',
                'title' => $item->title,
                'detail' => $item->notes ?? 'Penjualan',
                'amount' => $item->amount,
                'source' => 'Pemasukan',
            ];
        });

        $expenseLogs = (clone $expenseQuery)->get()->map(function ($item) {
            return (object) [
                'date' => Carbon::parse($item->expense_date),
                'created_at' => $item->created_at,
                'type' => 'expense',
                'title' => $item->title,
                'detail' => ucfirst($item->category),
                'amount' => $item->amount,
                'source' => $item->funding_source === 'today_sales'
                    ? 'Uang Penjualan'
                    : ($item->funding_source_note ?? 'Uang Lain'),
            ];
        });

        $activityLogs = $incomeLogs->concat($expenseLogs)
            ->sortByDesc(fn($log) => $log->date->format('Y-m-d') . ' ' . $log->created_at->format('H:i:s'))
            ->values();

        // Data untuk Laporan
        $reportSales = (clone $salesQuery)->latest()->get();
        $reportExpenses = (clone $expenseQuery)->latest('expense_date')->latest('id')->get();

        $periodLabel = $selectedMonth
            ? Carbon::createFromFormat('Y-m', $selectedMonth)->translatedFormat('F Y')
            : 'Keseluruhan (Semua Waktu)';

        return view('dashboard', compact(
            'products',
            'selectedMonth',
            'availableMonths',
            'periodLabel',
            'totalIncome',
            'totalExpense',
            'expenseFromSales',
            'expenseFromOther',
            'netCash',
            'recentSales',
            'recentExpenses',
            'lowStockProducts',
            'activityLogs',
            'reportSales',
            'reportExpenses'
        ));
    }

    public function printReport(Request $request)
    {
        $selectedMonth = $request->query('month'); // kosong = keseluruhan

        $incomeQuery = Income::query();
        $expenseQuery = Expense::query();
        $salesQuery = Sale::with('items.product');

        if ($selectedMonth) {
            [$year, $month] = explode('-', $selectedMonth);
            $incomeQuery->whereYear('income_date', $year)->whereMonth('income_date', $month);
            $expenseQuery->whereYear('expense_date', $year)->whereMonth('expense_date', $month);
            $salesQuery->whereYear('created_at', $year)->whereMonth('created_at', $month);
            $periodLabel = Carbon::createFromFormat('Y-m', $selectedMonth)->translatedFormat('F Y');
        } else {
            $periodLabel = 'Keseluruhan (Semua Waktu)';
        }

        $totalIncome = $incomeQuery->sum('amount');
        $totalExpense = (clone $expenseQuery)->sum('amount');
        $expenseFromSales = (clone $expenseQuery)->where('funding_source', 'today_sales')->sum('amount');
        $expenseFromOther = (clone $expenseQuery)->where('funding_source', 'other')->sum('amount');
        $netCash = $totalIncome - $expenseFromSales;

        $sales = $salesQuery->latest()->get();
        $expenses = $expenseQuery->latest('expense_date')->latest('id')->get();

        return view('report-print', compact(
            'periodLabel',
            'selectedMonth',
            'totalIncome',
            'totalExpense',
            'expenseFromSales',
            'expenseFromOther',
            'netCash',
            'sales',
            'expenses'
        ));
    }

    public function storeSale(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:0.01',
            'unit' => 'required|string|max:30',
            'total_amount' => 'required|integer|min:0',
            'payment_method' => 'required|in:cash,qris',
        ]);

        DB::transaction(function () use ($request) {
            $product = Product::findOrFail($request->product_id);
            $invoiceCode = 'TRX-' . now()->format('Ymd-His');

            $sale = Sale::create([
                'invoice_code' => $invoiceCode,
                'total_amount' => $request->total_amount,
                'paid_amount' => $request->total_amount,
                'change_amount' => 0,
                'payment_method' => $request->payment_method,
            ]);

            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'buy_price' => $product->buy_price,
                'qty' => $request->qty,
                'unit' => $request->unit,
                'price' => $product->sell_price,
                'subtotal' => $request->total_amount,
            ]);

            Income::create([
                'sale_id' => $sale->id,
                'title' => "Penjualan {$product->name} ({$request->qty} {$request->unit})",
                'amount' => $request->total_amount,
                'income_date' => now()->toDateString(),
                'notes' => $invoiceCode,
            ]);

            $product->decrement('stock', min($product->stock, (int) ceil($request->qty)));
        });

        return back()->with('success', 'Penjualan berhasil dicatat & masuk ke Pemasukan!');
    }

    public function storeExpense(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'amount' => 'required|integer|min:1',
            'category' => 'required|in:restock,operasional',
            'funding_source' => 'required|in:today_sales,other',
            'funding_source_note' => 'nullable|required_if:funding_source,other|string|max:150',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Expense::create([
            'title' => $request->title,
            'amount' => $request->amount,
            'category' => $request->category,
            'funding_source' => $request->funding_source,
            'funding_source_note' => $request->funding_source === 'other' ? $request->funding_source_note : null,
            'expense_date' => $request->expense_date,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function storeProduct(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'unit' => 'required|string|max:30',
        'buy_price' => 'required|integer|min:0',
        'sell_price' => 'required|integer|min:0',
        'stock' => 'required|integer|min:0',
        'min_stock' => 'required|integer|min:0',
    ]);

    Product::create($request->only('name', 'unit', 'buy_price', 'sell_price', 'stock', 'min_stock'));

    return back()
        ->with('success', 'Produk baru berhasil ditambahkan!')
        ->with('active_tab', 'produk');
}

public function bulkUpdateProducts(Request $request)
{
    $request->validate([
        'products' => 'required|array',
        'products.*.id' => 'required|exists:products,id',
        'products.*.name' => 'required|string|max:100',
        'products.*.unit' => 'required|string|max:30',
        'products.*.buy_price' => 'required|integer|min:0',
        'products.*.sell_price' => 'required|integer|min:0',
        'products.*.stock' => 'required|integer|min:0',
        'products.*.min_stock' => 'required|integer|min:0',
    ]);

    DB::transaction(function () use ($request) {
        foreach ($request->products as $data) {
            Product::where('id', $data['id'])->update([
                'name' => $data['name'],
                'unit' => $data['unit'],
                'buy_price' => $data['buy_price'],
                'sell_price' => $data['sell_price'],
                'stock' => $data['stock'],
                'min_stock' => $data['min_stock'],
            ]);
        }
    });

    return back()
        ->with('success', 'Semua perubahan produk berhasil disimpan!')
        ->with('active_tab', 'produk');
}

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'unit' => 'required|string|max:30',
            'buy_price' => 'required|integer|min:0',
            'sell_price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        $product->update($request->only('name', 'unit', 'buy_price', 'sell_price', 'stock', 'min_stock'));

        return back()->with('success', "Produk {$product->name} berhasil diperbarui!");
    }
}