<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Penyewaan Kamera Online')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-slate-900 text-white px-6 py-4 flex flex-wrap justify-between items-center gap-3">
        <div class="flex items-center gap-5">
            <a href="{{ route('home') }}" class="font-bold text-lg">Rental Kamera Online</a>
            <a href="{{ route('katalog.index') }}" class="text-sm hover:underline">Semua Produk</a>
            <a href="{{ route('keranjang.index') }}" class="text-sm hover:underline">Keranjang ({{ count(session('keranjang', [])) }})</a>
            <a href="{{ route('keranjang.index') }}" class="text-sm hover:underline">Keranjang ({{ count(session('keranjang', [])) }})</a>
        </div>
        <div class="flex items-center gap-3 text-sm">
            <form method="POST" action="{{ route('mode-teks.toggle') }}" class="inline">
                @csrf
                <button type="submit" class="border border-slate-500 px-2 py-1 rounded text-xs hover:bg-slate-800">
                    {{ session('mode_teks') ? 'Mode Gambar' : 'Mode Teks' }}
                </button>
            </form>
            @auth
                <span><strong>{{ auth()->user()->nama }}</strong></span>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="underline">Admin</a>
                    <a href="{{ route('admin.katalog.index') }}" class="underline">Kelola Katalog</a>
                    <a href="{{ route('admin.transaksi.index') }}" class="underline">Transaksi</a>
                    <a href="{{ route('admin.pengguna.index') }}" class="underline">Pengguna</a>
                    <a href="{{ route('admin.pengaturan.index') }}" class="underline">Pengaturan</a>
                @else
                    <a href="{{ route('penyewa.dashboard') }}" class="underline">Dashboard</a>
                    <a href="{{ route('penyewa.pesanan.index') }}" class="underline">Pesanan</a>
                    <a href="{{ route('penyewa.pesanan.index') }}" class="underline">Pesanan</a>
                    <a href="{{ route('penyewa.profil') }}" class="underline">Profil</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Login</a>
                <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 px-3 py-1 rounded">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-6xl w-full mx-auto p-6 flex-1">
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-emerald-100 text-emerald-800 border border-emerald-300">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800 border border-red-300">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
