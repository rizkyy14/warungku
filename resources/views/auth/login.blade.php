<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — WarungKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Motion (Motion One) -->
    <script type="module">
        import { animate, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

        window.addEventListener('DOMContentLoaded', () => {
            animate(
                ".login-card",
                { opacity: [0, 1], y: [24, 0], scale: [0.97, 1] },
                { duration: 0.55, easing: [0.22, 1, 0.36, 1] }
            );
            animate(
                ".stagger-item",
                { opacity: [0, 1], y: [14, 0] },
                { duration: 0.4, delay: stagger(0.06, { startDelay: 0.15 }), easing: [0.22, 1, 0.36, 1] }
            );
        });
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top left, #0ea5e9 0%, #0f172a 48%, #020617 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 overflow-x-hidden relative">

    <!-- Dekorasi Background Blur -->
    <div class="fixed -top-24 -left-24 w-96 h-96 bg-sky-500/25 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed -bottom-24 -right-24 w-96 h-96 bg-blue-600/25 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Main Split Card -->
    <div class="login-card relative z-10 w-full max-w-4xl bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden grid grid-cols-1 md:grid-cols-12">

        <!-- Panel Kiri: Branding (tampil penuh di desktop, ringkas di mobile) -->
        <div class="md:col-span-5 bg-gradient-to-br from-slate-950 via-sky-950 to-blue-900 text-white p-7 sm:p-9 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-40 h-40 rounded-full bg-sky-400/20 blur-2xl"></div>
            <div class="absolute -left-10 -bottom-10 w-44 h-44 rounded-full bg-blue-500/20 blur-2xl"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6 md:mb-10">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center shadow-lg shadow-sky-500/30">
                        <i data-lucide="store" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold tracking-tight">Warung<span class="text-sky-400">Ku</span></h1>
                        <p class="text-[11px] font-medium text-sky-200/80">Sistem Operasional Harian</p>
                    </div>
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold leading-snug tracking-tight">
                    Kelola Kas, Stok &amp; Penjualan Lebih Rapi.
                </h2>
                <p class="text-xs sm:text-sm text-sky-100/75 mt-3 leading-relaxed">
                    Pantau omzet harian, catat pengeluaran restock, dan kontrol harga barang dari satu dashboard.
                </p>
            </div>

            <div class="relative z-10 hidden md:flex items-center gap-2.5 mt-10 pt-5 border-t border-white/10 text-xs text-sky-200/80">
                <i data-lucide="shield-check" class="w-4 h-4 text-sky-400 shrink-0"></i>
                <span>Akses aman khusus Admin &amp; Owner</span>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="md:col-span-7 p-7 sm:p-10 flex flex-col justify-center">
            <div class="stagger-item mb-7">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-[11px] font-bold mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                    Login Admin
                </span>
                <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Selamat Datang Kembali</h3>
                <p class="text-sm text-slate-500 mt-1">Masukkan email dan password untuk membuka dashboard.</p>
            </div>

            @if($errors->any())
                <div class="stagger-item mb-5 flex items-center gap-2.5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-4">
                @csrf

                <div class="stagger-item">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Email</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@warung.test"
                            class="w-full rounded-xl bg-slate-50 border border-slate-200 pl-10 pr-4 py-3 text-sm font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                    </div>
                </div>

                <div class="stagger-item">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="password" name="password" id="password_input" required placeholder="••••••••"
                            class="w-full rounded-xl bg-slate-50 border border-slate-200 pl-10 pr-11 py-3 text-sm font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                        <button type="button" onclick="togglePassword()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-sky-600 transition">
                            <i data-lucide="eye" id="eye_icon" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="stagger-item flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                        <span class="text-xs font-medium text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <div class="stagger-item pt-2">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-blue-600/25 transition active:scale-[0.98]">
                        <span>Masuk ke Dashboard</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function togglePassword() {
            const input = document.getElementById('password_input');
            const icon = document.getElementById('eye_icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
</body>
</html>