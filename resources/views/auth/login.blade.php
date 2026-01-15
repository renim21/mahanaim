<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | HKBP Mahanaim</title>

<style>
body {
    margin:0;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#c7e3ff,#5fa8ff);
    font-family:Arial, Helvetica, sans-serif;
}

.card {
    background:white;
    width:380px;
    padding:30px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.logo {
    text-align:center;
    margin-bottom:20px;
}

.logo h1 {
    color:#1e3a8a;
    margin:0;
}

.logo p {
    color:#555;
    font-size:14px;
}

.alert {
    background:#dc2626;
    color:white;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:14px;
}

input {
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
    margin-bottom:15px;
}

button {
    width:100%;
    background:#2563eb;
    color:white;
    padding:10px;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}

button:hover {
    background:#1d4ed8;
}

.footer {
    text-align:center;
    font-size:13px;
    color:#777;
    margin-top:15px;
}
</style>
</head>

<body>

<div class="card">
    <div class="logo">
        <h1>HKBP Mahanaim</h1>
        <p>Sistem Informasi Gereja</p>
    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Masuk</button>

        <div style="text-align:center; font-size:13px; margin-top:12px;">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color:#2563eb; font-weight:bold;">
                Daftar di sini
            </a>
        </div>
    </form>

    <div class="footer">
        © {{ date('Y') }} HKBP Mahanaim
    </div>
</div>

</body>
</html>
