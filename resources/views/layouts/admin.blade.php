<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel — HKBP Mahanaim</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <aside class="w-64 bg-blue-900 text-white p-6">
        <h2 class="text-xl font-bold mb-6">MENU ADMIN</h2>

        <nav class="space-y-4">
            <a href="{{ route('admin.dashboard') }}" class="block hover:underline">Dashboard</a>
            <a href="{{ route('admin.jemaat.index') }}" class="block hover:underline">Data Jemaat</a>
            <a href="{{ route('admin.jadwal-ibadah.index') }}" class="block hover:underline">Kelola Jadwal Ibadah</a>
            <a href="#" class="block hover:underline">Kelola Pengumuman</a>
            <a href="#" class="block hover:underline">Kelola Keuangan</a>
            <a href="#" class="block hover:underline">Laporan</a>
        </nav>

        <div class="mt-10 border-t border-blue-700 pt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left hover:underline">Logout</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-10 bg-gray-50">
        @yield('content')
    </main>

</div>

</body>
</html>
