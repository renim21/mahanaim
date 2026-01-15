<h2 style="margin-bottom:8px;">HKBP Mahanaim</h2>

<hr>

<div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">

    <!-- KIRI -->
    <div style="font-size:18px; font-weight:bold;">
        Informasi Gereja Mahanaim
    </div>

    <!-- KANAN -->
    <div style="position:relative;">
        <span onclick="toggleMenu()" style="cursor:pointer; font-weight:500;">
            <div>
    {{ auth()->user()->name }} |
    <a href="{{ route('jemaat.profil') }}">Profil</a> |
    <a href="/logout"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Keluar
    </a>

    <form id="logout-form" action="/logout" method="POST" style="display:none">
        @csrf
    </form>
</div>

        </span>

        <div id="userMenu" style="
            display:none;
            position:absolute;
            right:0;
            top:28px;
            background:white;
            border:1px solid #ccc;
            padding:8px 12px;
            box-shadow:0 2px 6px rgba(0,0,0,0.15);
            border-radius:6px;
        ">
            <a href="/profile" style="display:block; margin-bottom:6px;">Profil</a>

            <a href="/logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>

            <form id="logout-form" action="/logout" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </div>
</div>

<hr>

<div style="margin-top:20px">
    <h3>Menu</h3>
    <ul style="line-height:1.8">
        <li><a href="{{ route('jemaat.jadwal') }}">📅 Lihat Jadwal Ibadah</a></li>
    </ul>
</div>

<script>
function toggleMenu() {
    let menu = document.getElementById('userMenu');
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
}
</script>
