<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan WarungKu — {{ $periodLabel }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 md:p-10 text-slate-800">

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        <!-- Toolbar Cetak -->
        <div class="no-print flex items-center justify-between mb-6 pb-4 border-b">
            <a href="{{ route('dashboard', $selectedMonth ? ['month' => $selectedMonth] : []) }}" class="text-sm font-semibold text-slate-600 hover:text-sky-600">
                ← Kembali ke Dashboard
            </a>
            <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold shadow">
                Cetak / Simpan PDF
            </button>
        </div>

        <!-- Kop Laporan -->
        <div class="text-center border-b-2 border-slate-800 pb-4 mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight">LAPORAN KEUANGAN WARUNGKU</h1>
            <p class="text-sm font-semibold text-sky-700 mt-1">Periode: {{ $periodLabel }}</p>
            <p class="text-xs text-slate-500 mt-1">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }}</p>
        </div>

        <!-- Ringkasan -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8 text-center">
            <div class="p-3 rounded-xl bg-slate-50 border">
                <p class="text-[11px] font-bold text-slate-500 uppercase">Total Pemasukan</p>
                <p class="text-base font-extrabold text-emerald-700 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border">
                <p class="text-[11px] font-bold text-slate-500 uppercase">Total Pengeluaran</p>
                <p class="text-base font-extrabold text-rose-700 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border">
                <p class="text-[11px] font-bold text-slate-500 uppercase">Keluar (Uang Lain)</p>
                <p class="text-base font-extrabold text-amber-700 mt-1">Rp {{ number_format($expenseFromOther, 0, ',', '.') }}</p>
            </div>
            <div class="p-3 rounded-xl bg-sky-50 border border-sky-200">
                <p class="text-[11px] font-bold text-sky-700 uppercase">Kas Bersih</p>
                <p class="text-base font-extrabold text-sky-800 mt-1">Rp {{ number_format($netCash, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Tabel Penjualan -->
        <h2 class="font-bold text-sm uppercase tracking-wider text-slate-700 mb-2">Rincian Penjualan</h2>
        <table class="w-full text-xs text-left border-collapse border border-slate-300 mb-8">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-slate-300 px-3 py-2">Tanggal</th>
                    <th class="border border-slate-300 px-3 py-2">Kode</th>
                    <th class="border border-slate-300 px-3 py-2">Produk & Qty</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td class="border border-slate-300 px-3 py-1.5">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td class="border border-slate-300 px-3 py-1.5">{{ $sale->invoice_code }}</td>
                        <td class="border border-slate-300 px-3 py-1.5">
                            @foreach($sale->items as $item)
                                {{ $item->product->name ?? '-' }} ({{ rtrim(rtrim($item->qty, '0'), '.') }} {{ $item->unit }})
                            @endforeach
                        </td>
                        <td class="border border-slate-300 px-3 py-1.5 text-right font-semibold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="border border-slate-300 px-3 py-4 text-center text-slate-400">Tidak ada data penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>

        <!-- Tabel Pengeluaran -->
        <h2 class="font-bold text-sm uppercase tracking-wider text-slate-700 mb-2">Rincian Pengeluaran</h2>
        <table class="w-full text-xs text-left border-collapse border border-slate-300">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-slate-300 px-3 py-2">Tanggal</th>
                    <th class="border border-slate-300 px-3 py-2">Keperluan</th>
                    <th class="border border-slate-300 px-3 py-2">Kategori</th>
                    <th class="border border-slate-300 px-3 py-2">Sumber Dana</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                    <tr>
                        <td class="border border-slate-300 px-3 py-1.5">{{ $exp->expense_date->format('d/m/Y') }}</td>
                        <td class="border border-slate-300 px-3 py-1.5">{{ $exp->title }}</td>
                        <td class="border border-slate-300 px-3 py-1.5">{{ ucfirst($exp->category) }}</td>
                        <td class="border border-slate-300 px-3 py-1.5">
                            {{ $exp->funding_source === 'today_sales' ? 'Uang Penjualan' : $exp->funding_source_note }}
                        </td>
                        <td class="border border-slate-300 px-3 py-1.5 text-right font-semibold">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border border-slate-300 px-3 py-4 text-center text-slate-400">Tidak ada data pengeluaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>