<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - HKBP Mahanaim</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>ADMIN</h2>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.jemaat.index') }}">Data Jemaat</a>
        <a href="{{ route('admin.jadwal-ibadah.index') }}">Kelola Jadwal Ibadah</a>
        <a href="{{ route('admin.pengumuman.index') }}">Kelola Pengumuman</a>
        <a href="#">Kelola Keuangan</a>

        <hr style="border-color:#374151; margin:15px 0">

        <form method="POST" action="/logout">
            @csrf
            <button class="logout-btn" style="width:100%">Logout</button>
        </form>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="header">
            <h2>@yield('title')</h2>
        </div>

        @yield('content')
    </div>

</div>

</body>
</html>
