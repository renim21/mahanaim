<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Jemaat — HKBP Mahanaim</title>

    <style>
        body {
            margin:0;
            font-family: "Segoe UI", sans-serif;
            background:#eef2f7;
        }

        .topbar {
            height:60px;
            background:white;
            padding:0 25px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            box-shadow:0 2px 6px rgba(0,0,0,.05);
        }

        .layout {
            display:flex;
        }

        .sidebar {
            width:230px;
            min-height:calc(100vh - 60px);
            background:#0277bd;
            padding:20px 15px;
        }

        .sidebar h3 {
            color:#fff;
            margin-bottom:15px;
            font-size:16px;
        }

        .sidebar a {
            display:block;
            padding:9px 12px;
            margin-bottom:5px;
            color:#fff;
            text-decoration:none;
            border-radius:6px;
            font-size:14px;
        }

        .sidebar a:hover {
            background:rgba(255,255,255,.18);
        }

        .content {
            flex:1;
            padding:25px;
        }

        .logout {
            margin-top:25px;
            border-top:1px solid rgba(255,255,255,.3);
            padding-top:15px;
        }
    </style>
</head>
<body>

<div class="topbar">
    <strong>HKBP Mahanaim</strong>
    <div>{{ auth()->user()->name }}</div>
</div>

<div class="layout">
    <div class="sidebar">
        <h3>MENU JEMAAT</h3>

        <a href="/jemaat">Dashboard</a>
        <a href="/jemaat/jadwal">Jadwal Ibadah</a>
        <a href="#">Pengumuman</a>
        <a href="/jemaat/booking">Booking Kursi</a>


        <div class="logout">
            <a href="/logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>
            <form id="logout-form" action="/logout" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>
</div>

</body>
</html>
