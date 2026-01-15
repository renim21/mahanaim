<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title','Dashboard Jemaat')</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial;background:#f1f5f9}

.sidebar{
    width:220px;
    background:#0284c7;
    color:white;
    height:100vh;
    position:fixed;
    left:0; top:0;
    padding:20px 15px;
}

.sidebar h2{margin:0 0 10px}
.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:8px;
    border-radius:6px;
    margin-bottom:4px;
}
.sidebar a:hover{background:#0369a1}

.main{
    margin-left:220px;
    padding:20px;
}

.header{
    background:white;
    padding:10px 14px;
    border-radius:8px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.user-name{font-weight:bold;color:#0f172a;text-decoration:none}
</style>
</head>

<body>

<div class="sidebar">
    <h2>JEMAAT</h2>

    <a href="{{ route('jemaat.dashboard') }}">Dashboard</a>
    <a href="{{ route('jemaat.jadwal') }}">Jadwal Ibadah</a>
    <a href="{{ route('jemaat.pengumuman') }}">Pengumuman</a>
    <a href="{{ route('jemaat.booking.list') }}">Booking Kursi</a>
    <a href="{{ route('jemaat.riwayat') }}">Riwayat Booking</a>

    <hr>

    <form action="/logout" method="POST">
        @csrf
        <button style="width:100%;background:#ef4444;color:white;border:none;padding:8px;border-radius:6px">
            Logout
        </button>
    </form>
</div>

<div class="main">
    <div class="header">
        <div></div>
        <a href="{{ route('jemaat.profil') }}" class="user-name">
            {{ auth()->user()->name }}
        </a>
    </div>

    <div style="margin-top:15px">
        @yield('content')
    </div>
</div>

</body>
</html>
