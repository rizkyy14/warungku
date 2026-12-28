<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WarungKu — Dashboard Operasional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Lenis Smooth Scroll -->
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <!-- Motion (Motion One) -->
    <script type="module">
        import { animate, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";
        window.motionAnimate = animate;
        window.motionStagger = stagger;

        window.addEventListener('DOMContentLoaded', () => {
            animate(
                ".stat-card",
                { opacity: [0, 1], y: [18, 0], scale: [0.97, 1] },
                { duration: 0.45, delay: stagger(0.07), easing: [0.22, 1, 0.36, 1] }
            );
            animate(
                ".panel-box",
                { opacity: [0, 1], y: [16, 0] },
                { duration: 0.45, delay: 0.2, easing: [0.22, 1, 0.36, 1] }
            );
        });
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #e0f2fe 0%, #f1f5f9 45%, #e2e8f0 100%);
        }
        html.lenis, html.lenis body {
            height: auto;
        }
        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="text-slate-800 antialiased overflow-x-hidden">

<!-- Mobile Backdrop -->
<div id="sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-sm z-40 hidden md:hidden transition-opacity"></div>

<div class="min-h-screen flex">
    <!-- Sidebar (Desktop Fixed / Mobile Drawer) -->
    <aside id="sidebar" class="fixed md:sticky top-0 left-0 z-50 h-screen w-72 bg-gradient-to-b from-slate-950 via-slate-900 to-sky-950 text-white p-6 flex flex-col justify-between transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-out shadow-2xl">
        <div>
            <!-- Brand Header -->
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center shadow-lg shadow-sky-500/30">
                        <i data-lucide="store" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold tracking-tight text-white">Warung<span class="text-sky-400">Ku</span></h1>
                        <p class="text-[11px] font-medium text-sky-200/70">Panel Operasional Harian</p>
                    </div>
                </div>
                <button onclick="toggleMobileSidebar()" class="md:hidden p-2 rounded-lg hover:bg-white/10 text-slate-300">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation -->
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 px-3 mb-3">Menu Utama</p>
            <nav class="space-y-2">
                <button onclick="showTab('ringkasan')" id="btn-ringkasan" class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-semibold text-sm shadow-lg shadow-sky-500/25 transition-all">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    <span>Ringkasan Kas</span>
                </button>
                <button onclick="showTab('penjualan')" id="btn-penjualan" class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white font-medium text-sm transition-all">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                    <span>Input Penjualan</span>
                </button>
                <button onclick="showTab('pengeluaran')" id="btn-pengeluaran" class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white font-medium text-sm transition-all">
                    <i data-lucide="wallet-cards" class="w-4 h-4"></i>
                    <span>Pengeluaran & Restock</span>
                </button>
                <button onclick="showTab('produk')" id="btn-produk" class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white font-medium text-sm transition-all">
                    <i data-lucide="package-search" class="w-4 h-4"></i>
                    <span>Master Produk</span>
                </button>
                <button onclick="showTab('log')" id="btn-log" class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white font-medium text-sm transition-all">
                    <i data-lucide="history" class="w-4 h-4"></i>
                    <span>Log Aktivitas</span>
                </button>
                <button onclick="showTab('laporan')" id="btn-laporan" class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white font-medium text-sm transition-all">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span>Laporan & Cetak</span>
                </button>
            </nav>
        </div>

        <!-- Sidebar Footer -->
        <div class="space-y-3 pt-5 border-t border-white/10">
            <div class="flex items-center gap-3 px-3 py-2 rounded-xl bg-white/5 border border-white/10">
                <div class="w-9 h-9 rounded-full bg-sky-500/20 border border-sky-400/40 flex items-center justify-center text-sky-300 font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin Warung' }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ now()->translatedFormat('d M Y') }}</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/20 text-xs font-semibold transition-all">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Mobile Top Bar -->
        <header class="md:hidden sticky top-0 z-30 glass-card border-b border-slate-200/80 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-500 to-blue-600 flex items-center justify-center text-white shadow">
                    <i data-lucide="store" class="w-5 h-5"></i>
                </div>
                <span class="font-extrabold text-slate-900 tracking-tight">Warung<span class="text-sky-600">Ku</span></span>
            </div>
            <button onclick="toggleMobileSidebar()" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-5 sm:p-8 lg:p-10 max-w-7xl w-full mx-auto">
            <!-- Flash Alerts -->
            @if(session('success'))
                <div class="panel-box mb-6 flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="check" class="w-4 h-4"></i>
                    </div>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="panel-box mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                    <div class="flex items-center gap-2 font-bold text-sm mb-1">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        <span>Ada yang perlu diperiksa:</span>
                    </div>
                    <ul class="list-disc pl-6 text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TAB: RINGKASAN -->
            <!-- TAB: RINGKASAN -->
            <section id="tab-ringkasan" class="tab-content space-y-8">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-bold mb-2">
                            <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                            Live Operasional
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Ringkasan Kas — {{ $periodLabel }}
                        </h2>
                        <p class="text-sm text-slate-500 mt-1">
                            {{ now()->translatedFormat('l, d F Y') }} • Pantau kas keseluruhan, pengeluaran, &amp; stok warung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Filter Bulan -->
                        <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                            <select name="month" onchange="this.form.submit()" class="rounded-xl bg-white border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm focus:ring-2 focus:ring-sky-500 outline-none">
                                <option value="">Semua Bulan (Keseluruhan)</option>
                                @foreach($availableMonths as $m)
                                    <option value="{{ $m }}" {{ $selectedMonth === $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('F Y') }}
                                    </option>
                                @endforeach
                            </select>
                            @if($selectedMonth)
                                <a href="{{ route('dashboard') }}" class="px-3 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold transition">
                                    Reset
                                </a>
                            @endif
                        </form>

                        <button onclick="showTab('penjualan')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs sm:text-sm font-bold shadow-lg shadow-sky-600/25 transition active:scale-95">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            Catat Jualan
                        </button>
                        <button onclick="showTab('pengeluaran')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs sm:text-sm font-bold shadow-sm transition active:scale-95">
                            <i data-lucide="minus-circle" class="w-4 h-4 text-rose-500"></i>
                            Pengeluaran
                        </button>
                    </div>
                </div>

                <!-- Stat Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                    <div class="stat-card glass-card p-6 rounded-2xl border border-white shadow-lg shadow-slate-200/60 hover:-translate-y-1 transition-transform">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pemasukan</span>
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <i data-lucide="trending-up" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-2">{{ $selectedMonth ? 'Bulan terpilih' : 'Total keseluruhan' }}</p>
                    </div>

                    <div class="stat-card glass-card p-6 rounded-2xl border border-white shadow-lg shadow-slate-200/60 hover:-translate-y-1 transition-transform">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pengeluaran</span>
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                                <i data-lucide="arrow-down-right" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                        <p class="text-xs text-rose-600 font-semibold mt-2">
                            Dari kas jualan: Rp {{ number_format($expenseFromSales, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="stat-card glass-card p-6 rounded-2xl border border-white shadow-lg shadow-slate-200/60 hover:-translate-y-1 transition-transform">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Keluar (Uang Lain)</span>
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                                <i data-lucide="wallet" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">Rp {{ number_format($expenseFromOther, 0, ',', '.') }}</p>
                        <p class="text-xs text-amber-600 font-semibold mt-2">Di luar kas penjualan</p>
                    </div>

                    <div class="stat-card bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-700 text-white p-6 rounded-2xl shadow-xl shadow-blue-600/25 hover:-translate-y-1 transition-transform relative overflow-hidden">
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
                        <div class="flex items-center justify-between mb-4 relative z-10">
                            <span class="text-xs font-bold text-sky-100 uppercase tracking-wider">Kas Bersih</span>
                            <div class="w-10 h-10 rounded-xl bg-white/20 text-white flex items-center justify-center">
                                <i data-lucide="banknote" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <p class="text-2xl sm:text-3xl font-extrabold relative z-10">Rp {{ number_format($netCash, 0, ',', '.') }}</p>
                        <p class="text-xs text-sky-100/90 font-medium mt-2 relative z-10">Pemasukan − Keluar Kas Jualan</p>
                    </div>
                </div>

                @if($lowStockProducts->count() > 0)
                    <div class="panel-box rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 p-5 shadow-sm">
                        <div class="flex items-center gap-2.5 text-amber-800 font-bold text-sm mb-3">
                            <i data-lucide="triangle-alert" class="w-5 h-5 text-amber-500"></i>
                            <span>Peringatan Stok Menipis ({{ $lowStockProducts->count() }} Produk)</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($lowStockProducts as $item)
                                <span class="px-3.5 py-1.5 bg-white border border-amber-200 text-amber-900 rounded-full text-xs font-bold shadow-sm">
                                    {{ $item->name }} • Sisa {{ $item->stock }} {{ $item->unit }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Recent Activity Tables -->
                <div class="panel-box grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="glass-card rounded-2xl border border-white shadow-lg shadow-slate-200/50 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <i data-lucide="receipt" class="w-4 h-4 text-emerald-500"></i>
                                Penjualan Terakhir
                            </h3>
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">{{ $selectedMonth ? $periodLabel : 'Terbaru' }}</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-200">
                                    <tr>
                                        <th class="py-3">Produk</th>
                                        <th class="py-3">Qty</th>
                                        <th class="py-3 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($recentSales as $sale)
                                        @foreach($sale->items as $item)
                                            <tr class="hover:bg-sky-50/50 transition-colors">
                                                <td class="py-3 font-semibold text-slate-800">{{ $item->product->name ?? '-' }}</td>
                                                <td class="py-3 text-slate-600">{{ rtrim(rtrim($item->qty, '0'), '.') }} {{ $item->unit }}</td>
                                                <td class="py-3 text-right text-emerald-600 font-bold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    @empty
                                        <tr><td colspan="3" class="py-6 text-center text-slate-400 text-xs">Belum ada transaksi penjualan pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="glass-card rounded-2xl border border-white shadow-lg shadow-slate-200/50 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <i data-lucide="arrow-up-right-from-circle" class="w-4 h-4 text-rose-500"></i>
                                Pengeluaran Terakhir
                            </h3>
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-rose-100 text-rose-700">Restock &amp; Ops</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-200">
                                    <tr>
                                        <th class="py-3">Keperluan</th>
                                        <th class="py-3">Sumber</th>
                                        <th class="py-3 text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($recentExpenses as $exp)
                                        <tr class="hover:bg-rose-50/40 transition-colors">
                                            <td class="py-3 font-semibold text-slate-800">{{ $exp->title }}</td>
                                            <td class="py-3 text-xs">
                                                @if($exp->funding_source === 'today_sales')
                                                    <span class="px-2.5 py-1 rounded-full bg-sky-100 text-sky-700 font-bold">Uang Penjualan</span>
                                                @else
                                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold">{{ $exp->funding_source_note }}</span>
                                                @endif
                                            </td>
                                            <td class="py-3 text-right text-rose-600 font-bold">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="py-6 text-center text-slate-400 text-xs">Belum ada pengeluaran pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB: INPUT PENJUALAN -->
            <section id="tab-penjualan" class="tab-content hidden space-y-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Input Penjualan Baru</h2>
                    <p class="text-sm text-slate-500 mt-1">Pilih barang dari dropdown, qty bebas ketik, otomatis masuk ke tabel pemasukan.</p>
                </div>

                <div class="glass-card rounded-3xl border border-white shadow-xl shadow-slate-200/60 p-6 sm:p-8 max-w-2xl">
                    <form action="{{ route('sales.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Pilih Produk</label>
                            <select name="product_id" id="sale_product" onchange="calcSaleTotal()" required class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-medium focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition">
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" data-price="{{ $p->sell_price }}" data-unit="{{ $p->unit }}">
                                        {{ $p->name }} — Rp {{ number_format($p->sell_price, 0, ',', '.') }} / {{ $p->unit }} (Stok: {{ $p->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Quantity (bebas ketik)</label>
                                <input type="number" step="0.01" min="0.01" name="qty" id="sale_qty" value="1" oninput="calcSaleTotal()" required class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500 outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Satuan</label>
                                <select name="unit" id="sale_unit" required class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500 outline-none transition">
                                    <option value="kg">kg</option>
                                    <option value="liter">liter</option>
                                    <option value="bks">bks</option>
                                    <option value="tabung">tabung</option>
                                    <option value="butir">butir</option>
                                    <option value="bungkus">bungkus</option>
                                    <option value="pcs">pcs</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Total Harga (Rp) — otomatis, bisa diedit</label>
                            <input type="number" name="total_amount" id="sale_total" required class="w-full rounded-xl bg-emerald-50/70 border border-emerald-200 p-3.5 text-lg font-extrabold text-emerald-700 focus:ring-2 focus:ring-emerald-500 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Metode Pembayaran</label>
                            <select name="payment_method" class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500 outline-none transition">
                                <option value="cash">Tunai / Cash</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-blue-600/25 transition active:scale-[0.98]">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            Simpan Penjualan & Masuk Pemasukan
                        </button>
                    </form>
                </div>
            </section>

            <!-- TAB: PENGELUARAN & RESTOCK -->
            <section id="tab-pengeluaran" class="tab-content hidden space-y-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Input Pengeluaran / Restock</h2>
                    <p class="text-sm text-slate-500 mt-1">Tentukan apakah dana diambil dari uang penjualan hari ini atau dari sumber lain.</p>
                </div>

                <div class="glass-card rounded-3xl border border-white shadow-xl shadow-slate-200/60 p-6 sm:p-8 max-w-2xl">
                    <form action="{{ route('expenses.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Keperluan Pengeluaran</label>
                            <input type="text" name="title" placeholder="Contoh: Restock Gas 3kg" required class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-medium focus:ring-2 focus:ring-rose-500 outline-none transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Nominal (Rp)</label>
                                <input type="number" name="amount" min="1" required class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-bold text-rose-600 focus:ring-2 focus:ring-rose-500 outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Kategori</label>
                                <select name="category" class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-semibold focus:ring-2 focus:ring-rose-500 outline-none transition">
                                    <option value="restock">Restock Barang</option>
                                    <option value="operasional">Operasional</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Sumber Dana Pengeluaran</label>
                            <select name="funding_source" id="funding_source" onchange="toggleOtherSource()" class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-semibold focus:ring-2 focus:ring-rose-500 outline-none transition">
                                <option value="today_sales">Uang Penjualan Hari Ini</option>
                                <option value="other">Uang Lainnya</option>
                            </select>
                        </div>

                        <div id="other_source_wrap" class="hidden">
                            <label class="block text-xs font-bold uppercase tracking-wider text-amber-700 mb-2">Dari Uang Apa?</label>
                            <input type="text" name="funding_source_note" id="funding_source_note" placeholder="Contoh: Uang Pribadi Owner / Transfer BCA" class="w-full rounded-xl bg-amber-50 border border-amber-300 p-3.5 text-sm font-medium focus:ring-2 focus:ring-amber-500 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Tanggal</label>
                            <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl bg-white border border-slate-200 p-3.5 text-sm font-medium focus:ring-2 focus:ring-rose-500 outline-none transition">
                        </div>

                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-600 hover:to-red-700 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-rose-600/25 transition active:scale-[0.98]">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            Simpan Pengeluaran
                        </button>
                    </form>
                </div>
            </section>

            <!-- TAB: MASTER PRODUK -->
            <section id="tab-produk" class="tab-content hidden space-y-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Master Produk & Harga</h2>
                    <p class="text-sm text-slate-500 mt-1">Tambah barang baru atau ubah harga modal/jual kapan saja sesuai harga pasar.</p>
                </div>

                <!-- Form Tambah Produk -->
                <div class="glass-card rounded-2xl border border-white shadow-lg shadow-slate-200/50 p-6">
                    <h3 class="font-bold text-sm text-slate-800 mb-4 flex items-center gap-2">
                        <i data-lucide="plus-square" class="w-4 h-4 text-emerald-500"></i>
                        Tambah Produk Baru
                    </h3>
                    <form action="{{ route('products.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="text-[11px] font-bold uppercase text-slate-500">Nama</label>
                            <input type="text" name="name" required class="w-full mt-1 border border-slate-200 rounded-xl p-2.5 text-sm bg-white focus:ring-2 focus:ring-sky-500 outline-none">
                        </div>
                        <div>
                            <label class="text-[11px] font-bold uppercase text-slate-500">Satuan</label>
                            <input type="text" name="unit" value="pcs" required class="w-full mt-1 border border-slate-200 rounded-xl p-2.5 text-sm bg-white focus:ring-2 focus:ring-sky-500 outline-none">
                        </div>
                        <div>
                            <label class="text-[11px] font-bold uppercase text-slate-500">Harga Modal</label>
                            <input type="number" name="buy_price" min="0" required class="w-full mt-1 border border-slate-200 rounded-xl p-2.5 text-sm bg-white focus:ring-2 focus:ring-sky-500 outline-none">
                        </div>
                        <div>
                            <label class="text-[11px] font-bold uppercase text-slate-500">Harga Jual</label>
                            <input type="number" name="sell_price" min="0" required class="w-full mt-1 border border-slate-200 rounded-xl p-2.5 text-sm bg-white focus:ring-2 focus:ring-sky-500 outline-none">
                        </div>
                        <div>
                            <label class="text-[11px] font-bold uppercase text-slate-500">Stok / Min</label>
                            <div class="flex gap-1.5 mt-1">
                                <input type="number" name="stock" value="0" min="0" required class="w-1/2 border border-slate-200 rounded-xl p-2.5 text-sm bg-white">
                                <input type="number" name="min_stock" value="5" min="0" required class="w-1/2 border border-slate-200 rounded-xl p-2.5 text-sm bg-white">
                            </div>
                        </div>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm shadow-md shadow-emerald-600/20 transition active:scale-95">
                            Tambah
                        </button>
                    </form>
                </div>

                <!-- Tabel Edit Produk -->
                <!-- Tabel Edit Produk (1 Tombol Simpan untuk Semua) -->
<form action="{{ route('products.bulkUpdate') }}" method="POST" class="glass-card rounded-2xl border border-white shadow-lg shadow-slate-200/50 p-6">
    @csrf
    @method('PUT')

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <h3 class="font-bold text-sm text-slate-800 flex items-center gap-2">
            <i data-lucide="edit-3" class="w-4 h-4 text-sky-500"></i>
            Daftar Produk (Edit Langsung &amp; Simpan Sekaligus)
        </h3>
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-sky-600/20 transition active:scale-95">
            <i data-lucide="save" class="w-4 h-4"></i>
            Simpan Semua Perubahan
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left min-w-[680px]">
            <thead class="text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-200">
                <tr>
                    <th class="py-3 pr-2">Nama</th>
                    <th class="py-3 pr-2">Satuan</th>
                    <th class="py-3 pr-2">Harga Modal</th>
                    <th class="py-3 pr-2">Harga Jual</th>
                    <th class="py-3 pr-2">Stok</th>
                    <th class="py-3">Min Stok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($products as $index => $p)
                    <tr class="hover:bg-sky-50/40 transition-colors">
                        <td class="py-2.5 pr-2">
                            <input type="hidden" name="products[{{ $index }}][id]" value="{{ $p->id }}">
                            <input type="text" name="products[{{ $index }}][name]" value="{{ $p->name }}" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-36 bg-white text-sm font-medium focus:ring-2 focus:ring-sky-500 outline-none">
                        </td>
                        <td class="py-2.5 pr-2">
                            <input type="text" name="products[{{ $index }}][unit]" value="{{ $p->unit }}" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-20 bg-white text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                        </td>
                        <td class="py-2.5 pr-2">
                            <input type="number" name="products[{{ $index }}][buy_price]" value="{{ $p->buy_price }}" min="0" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-28 bg-white text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                        </td>
                        <td class="py-2.5 pr-2">
                            <input type="number" name="products[{{ $index }}][sell_price]" value="{{ $p->sell_price }}" min="0" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-28 bg-white text-sm font-semibold text-sky-700 focus:ring-2 focus:ring-sky-500 outline-none">
                        </td>
                        <td class="py-2.5 pr-2">
                            <input type="number" name="products[{{ $index }}][stock]" value="{{ $p->stock }}" min="0" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-20 bg-white text-sm font-bold focus:ring-2 focus:ring-sky-500 outline-none">
                        </td>
                        <td class="py-2.5">
                            <input type="number" name="products[{{ $index }}][min_stock]" value="{{ $p->min_stock }}" min="0" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-20 bg-white text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</form>
                {{-- <div class="glass-card rounded-2xl border border-white shadow-lg shadow-slate-200/50 p-6 overflow-x-auto">
                    <table class="w-full text-sm text-left min-w-[720px]">
                        <thead class="text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-200">
                            <tr>
                                <th class="py-3 pr-2">Nama</th>
                                <th class="py-3 pr-2">Satuan</th>
                                <th class="py-3 pr-2">Harga Modal</th>
                                <th class="py-3 pr-2">Harga Jual</th>
                                <th class="py-3 pr-2">Stok</th>
                                <th class="py-3 pr-2">Min Stok</th>
                                <th class="py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($products as $p)
                                <tr class="hover:bg-sky-50/40 transition-colors">
                                    <form action="{{ route('products.update', $p->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <td class="py-2.5 pr-2"><input type="text" name="name" value="{{ $p->name }}" class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-32 bg-white text-sm font-medium"></td>
                                        <td class="py-2.5 pr-2"><input type="text" name="unit" value="{{ $p->unit }}" class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-20 bg-white text-sm"></td>
                                        <td class="py-2.5 pr-2"><input type="number" name="buy_price" value="{{ $p->buy_price }}" class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-28 bg-white text-sm"></td>
                                        <td class="py-2.5 pr-2"><input type="number" name="sell_price" value="{{ $p->sell_price }}" class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-28 bg-white text-sm font-semibold text-sky-700"></td>
                                        <td class="py-2.5 pr-2"><input type="number" name="stock" value="{{ $p->stock }}" class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-20 bg-white text-sm font-bold"></td>
                                        <td class="py-2.5 pr-2"><input type="number" name="min_stock" value="{{ $p->min_stock }}" class="border border-slate-200 rounded-lg px-2.5 py-1.5 w-20 bg-white text-sm"></td>
                                        <td class="py-2.5">
                                            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold shadow-sm transition active:scale-95">Simpan</button>
                                        </td>
                                    </form>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div> --}}
            </section>
            <!-- TAB: LOG AKTIVITAS -->
<section id="tab-log" class="tab-content hidden space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Log Aktivitas</h2>
            <p class="text-sm text-slate-500 mt-1">Riwayat gabungan penjualan &amp; pengeluaran • Periode: <strong>{{ $periodLabel }}</strong></p>
        </div>
        <form method="GET" action="{{ route('dashboard') }}">
            <select name="month" onchange="this.form.submit()" class="rounded-xl bg-white border border-slate-200 px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm">
                <option value="">Semua Bulan (Keseluruhan)</option>
                @foreach($availableMonths as $m)
                    <option value="{{ $m }}" {{ $selectedMonth === $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('F Y') }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="glass-card rounded-2xl border border-white shadow-lg shadow-slate-200/50 p-6 overflow-x-auto">
        <table class="w-full text-sm text-left min-w-[680px]">
            <thead class="text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-200">
                <tr>
                    <th class="py-3">Tanggal</th>
                    <th class="py-3">Tipe</th>
                    <th class="py-3">Aktivitas</th>
                    <th class="py-3">Sumber / Detail</th>
                    <th class="py-3 text-right">Nominal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($activityLogs as $log)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3 text-xs text-slate-500">{{ $log->date->format('d/m/Y') }}</td>
                        <td class="py-3">
                            @if($log->type === 'sale')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold">Penjualan</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-bold">Pengeluaran</span>
                            @endif
                        </td>
                        <td class="py-3 font-semibold text-slate-800">{{ $log->title }}</td>
                        <td class="py-3 text-xs text-slate-600">{{ $log->source }} • {{ $log->detail }}</td>
                        <td class="py-3 text-right font-bold {{ $log->type === 'sale' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $log->type === 'sale' ? '+' : '-' }} Rp {{ number_format($log->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada aktivitas pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<!-- TAB: LAPORAN & CETAK -->
<section id="tab-laporan" class="tab-content hidden space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Laporan &amp; Cetak</h2>
            <p class="text-sm text-slate-500 mt-1">Periode aktif: <strong>{{ $periodLabel }}</strong></p>
        </div>
        <div class="flex flex-wrap gap-2">
            <form method="GET" action="{{ route('dashboard') }}">
                <select name="month" onchange="this.form.submit()" class="rounded-xl bg-white border border-slate-200 px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm">
                    <option value="">Semua Bulan (Keseluruhan)</option>
                    @foreach($availableMonths as $m)
                        <option value="{{ $m }}" {{ $selectedMonth === $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('F Y') }}
                        </option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('reports.print') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-bold shadow">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Cetak Keseluruhan
            </a>
            @if($selectedMonth)
                <a href="{{ route('reports.print', ['month' => $selectedMonth]) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs sm:text-sm font-bold shadow">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    Cetak {{ $periodLabel }}
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-card p-5 rounded-2xl border border-white shadow">
            <p class="text-xs font-bold text-slate-500 uppercase">Total Pemasukan</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
        </div>
        <div class="glass-card p-5 rounded-2xl border border-white shadow">
            <p class="text-xs font-bold text-slate-500 uppercase">Total Pengeluaran</p>
            <p class="text-2xl font-extrabold text-rose-600 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        </div>
        <div class="glass-card p-5 rounded-2xl border border-white shadow">
            <p class="text-xs font-bold text-sky-600 uppercase">Kas Bersih ({{ $periodLabel }})</p>
            <p class="text-2xl font-extrabold text-sky-700 mt-1">Rp {{ number_format($netCash, 0, ',', '.') }}</p>
        </div>
    </div>
</section>
        </main>
    </div>
</div>

<script>
    // Init Lucide Icons
    lucide.createIcons();

    // Init Lenis Smooth Scroll
    const lenis = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });
    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // Mobile Sidebar Drawer Toggle
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }

    // Tab Switcher + Motion Animation
    function showTab(name) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        const target = document.getElementById('tab-' + name);
        target.classList.remove('hidden');

        if (window.motionAnimate) {
            window.motionAnimate(
                target,
                { opacity: [0, 1], y: [14, 0] },
                { duration: 0.35, easing: [0.22, 1, 0.36, 1] }
            );
        }

        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-gradient-to-r', 'from-sky-500', 'to-blue-600', 'text-white', 'shadow-lg', 'shadow-sky-500/25', 'font-semibold');
            btn.classList.add('text-slate-300', 'hover:bg-white/10', 'font-medium');
        });
        const activeBtn = document.getElementById('btn-' + name);
        activeBtn.classList.add('bg-gradient-to-r', 'from-sky-500', 'to-blue-600', 'text-white', 'shadow-lg', 'shadow-sky-500/25', 'font-semibold');
        activeBtn.classList.remove('text-slate-300', 'hover:bg-white/10', 'font-medium');

        // Auto-close sidebar on mobile after selecting tab
        if (window.innerWidth < 768) {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.add('hidden');
        }

        // Smooth scroll back to top
        lenis.scrollTo(0, { immediate: false });
    }

    function calcSaleTotal() {
        const select = document.getElementById('sale_product');
        const option = select.options[select.selectedIndex];
        const price = parseFloat(option.getAttribute('data-price')) || 0;
        const unit = option.getAttribute('data-unit');
        const qty = parseFloat(document.getElementById('sale_qty').value) || 0;

        if (unit) {
            const unitSelect = document.getElementById('sale_unit');
            if ([...unitSelect.options].some(o => o.value === unit)) {
                unitSelect.value = unit;
            }
        }
        document.getElementById('sale_total').value = Math.round(price * qty);
    }

    function toggleOtherSource() {
        const val = document.getElementById('funding_source').value;
        const wrap = document.getElementById('other_source_wrap');
        const input = document.getElementById('funding_source_note');
        if (val === 'other') {
            wrap.classList.remove('hidden');
            input.setAttribute('required', 'required');
            if (window.motionAnimate) {
                window.motionAnimate(wrap, { opacity: [0, 1], y: [8, 0] }, { duration: 0.25 });
            }
        } else {
            wrap.classList.add('hidden');
            input.removeAttribute('required');
        }
    }
    // Auto-buka tab terakhir setelah form disubmit (misal balik ke Master Produk)
@if(session('active_tab'))
    window.addEventListener('DOMContentLoaded', () => {
        showTab("{{ session('active_tab') }}");
    });
@endif
</script>
</body>
</html>