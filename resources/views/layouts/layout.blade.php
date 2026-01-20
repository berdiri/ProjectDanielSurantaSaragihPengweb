<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Informasi Akademik</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            display: flex;
            background-color: #f4f6f9;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 20px;
            position: fixed;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 22px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .menu a:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 240px;
            width: calc(100% - 240px);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            height: 60px;
            background-color: #2a5298;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .logout-btn {
            padding: 6px 10px; /* Adjusted padding to make the button slightly smaller */
            background-color: #fff;
            color: #2a5298;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid rgba(0,0,0,0.06);
        }

        .logout-btn:hover {
            background-color: #f1f1f1;
            color: #2a5298;
        }

        /* ===== CONTENT ===== */
        .content {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            margin: 20px;
            flex: 1;
        }

        /* ===== HEADER CONTENT ===== */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .content-header h2 {
            font-size: 22px;
            font-weight: 600;
        }

        /* ===== BUTTON ===== */
        .btn {
            padding: 9px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-primary {
            background-color: #2a5298;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #1e3c72;
        }

        .btn-success {
            background-color: #28a745;
            color: #fff;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #000;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #2a5298;
            color: #fff;
            font-size: 14px;
        }

        td {
            font-size: 14px;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding: 12px;
            font-size: 13px;
            color: #666;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                width: calc(100% - 200px);
            }

            .content-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2 style="display:flex;align-items:center;justify-content:center;gap:10px;">
        <a href="{{ url('/dashboard') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit;">
            <img src="{{ asset('images/LogoAkademik.png') }}" alt="Logo Akademik" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
            <span>Akademik</span>
        </a>
    </h2>

    <!-- USER INFO -->
    <a href="{{ url('/profile') }}" style="display:flex;align-items:center;gap:10px;padding:12px 15px;margin-bottom:10px;border-radius:8px;text-decoration:none;color:#fff;">
        <div style="width:40px;height:40px;border-radius:50%;background-color:{{ session('user_role') === 'mahasiswa' ? '#28a745' : '#fff' }};color:{{ session('user_role') === 'mahasiswa' ? '#fff' : '#2a5298' }};display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;">
            {{ session('user_role') === 'admin' ? 'AD' : 'MHS' }}
        </div>
        <div>
            <strong>{{ session('user_name') }}</strong><br>
            <span style="font-size:14px;color:rgba(255,255,255,0.8);">{{ session('user_role') }}</span><br>
            <span style="display:flex;align-items:center;gap:5px;font-size:14px;color:rgba(255,255,255,0.8);">
                <span style="width:8px;height:8px;background-color:#00ff00;border-radius:50%;display:inline-block;"></span>
                Online
            </span>
        </div>
    </a>

    <div class="menu">
        <a href="{{ url('/dashboard') }}"><i class="fa-solid fa-house"></i> Home</a>

        @if(session('user_role') === 'admin')
            <a href="{{ url('/mahasiswa') }}"><i class="fa-solid fa-users"></i> Data Mahasiswa</a>
            <a href="{{ url('/jurusan') }}"><i class="fa-solid fa-building-columns"></i> Data Jurusan</a>
            <a href="{{ url('/matakuliah') }}"><i class="fa-solid fa-book"></i> Data Matakuliah</a>
            <a href="{{ url('/dosen') }}"><i class="fa-solid fa-calendar-days"></i> Data Dosen</a>
            <a href="{{ url('/jadwal') }}"><i class="fa-solid fa-clock"></i> Data Jadwal</a>
            <a href="{{ url('/users') }}"><i class="fa-solid fa-user-gear"></i> Kelola Pengguna</a>
        @endif

        @if(session('user_role') === 'mahasiswa')
            <a href="{{ url('/krs') }}"><i class="fa-solid fa-file-signature"></i> KRS</a>
        @endif
    </div>
</div>

<!-- MAIN -->
<div class="main-content">
    <div class="topbar">
        <div style="margin-right:auto;padding:8px 16px;color:#fff;align-self:center;font-weight:600;">
            Selamat Datang, <strong style="font-weight:700;">{{ session('user_name') }}</strong> | Portal Informasi Akademik
        </div>
        <a href="{{ url('/logout') }}" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>

    <div class="content">
        @yield('content')
    </div>

    
    <div id="realtime-login" style="text-align:center;font-size:13px;color:#666;padding:6px 0;"></div>

    <div class="footer">
        © <strong>Portal Sistem Akademik</strong> {{ date('Y') }}. All Rights Reserved.<br>
        Developed by <strong>Daniel Suranta Saragih.</strong>
    </div>
</div>

<script>
(function(){
    function updateClock(){
        const now = new Date();
        const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
        const wib = new Date(utc + (7 * 3600000));
        const dayNames = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const day = dayNames[wib.getDay()];
        const date = wib.getDate();
        const month = monthNames[wib.getMonth()];
        const year = wib.getFullYear();
        const hh = String(wib.getHours()).padStart(2,'0');
        const mm = String(wib.getMinutes()).padStart(2,'0');
        const ss = String(wib.getSeconds()).padStart(2,'0');
        const text = `Login : ${day}, ${date} ${month} ${year} | ${hh}:${mm}:${ss} WIB`;
        var el = document.getElementById('realtime-login');
        if(el) el.textContent = text;
    }
    updateClock();
    setInterval(updateClock, 1000);
})();
</script>

{{-- Global delete modal include --}}
@include('partials.delete-modal')

</body>
</html>
