@extends('layouts.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f5f7fb;
        color: #2c2c2c;
    }

    .page-title {
        font-size: 22px;
        font-weight: 500;
        margin-bottom: 14px;
    }

    .dashboard-container {
        max-width: 820px;
    }

    .dashboard-card {
        background: #ffffff;
        padding: 20px 22px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    .dashboard-card h2 {
        font-size: 17px;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .dashboard-card p {
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 8px;
        color: #444;
    }

    .feature-list {
        margin-top: 10px;
        padding-left: 16px;
    }

    .feature-list li {
        font-size: 13.8px;
        margin-bottom: 4px;
    }

    .note-text {
        margin-top: 10px;
        font-size: 12.8px;
        color: #6b7280;
    }

    .social-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
        background-color: #ffffff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .social-links a {
        text-decoration: none;
        color: inherit;
        text-align: center;
        padding: 10px;
        border-radius: 8px;
        transition: transform 0.3s, box-shadow 0.3s;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
    }

    .social-links a:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .social-links img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        margin-bottom: 10px;
    }

    .social-links .description {
        font-size: 13px;
        color: #555;
        margin-top: 6px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    th {
        background-color: #2a5298;
        color: #fff;
        font-size: 14px;
    }

    tr:hover {
        background-color: #f1f5f9;
    }

    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0);
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding-top: 50px;
        z-index: 1000;
        opacity: 0;
        animation: fadeInBackground 0.5s forwards;
    }

    .popup-content {
        background: rgba(255, 255, 255, 0.9);
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        position: relative;
        width: 320px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        transform: translateY(-50px);
        animation: slideInFromTop 0.5s forwards;
    }

    .popup-content img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin-bottom: 10px;
    }

    .popup-content .description {
        font-size: 14px;
        color: #555;
        margin-bottom: 10px;
    }

    .popup-content .close-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: none;
        color: #ff5c5c;
        border: none;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: transform 0.3s, color 0.3s;
    }

    .popup-content .close-btn:hover {
        color: #e04e4e;
        transform: rotate(90deg) scale(1.2);
    }

    .popup-content .close-btn svg {
        width: 24px;
        height: 24px;
    }

    @keyframes fadeInBackground {
        from { background: rgba(0, 0, 0, 0); opacity: 0; }
        to { background: rgba(0, 0, 0, 0.7); opacity: 1; }
    }

    @keyframes fadeOutBackground {
        from { background: rgba(0, 0, 0, 0.7); opacity: 1; }
        to { background: rgba(0, 0, 0, 0); opacity: 0; }
    }

    @keyframes slideInFromTop {
        from { transform: translateY(-50px); }
        to { transform: translateY(0); }
    }

    @keyframes slideOutToTop {
        from { transform: translateY(0); }
        to { transform: translateY(-50px); }
    }
</style>

<div class="social-links">
    <a href="https://chat.whatsapp.com/example" target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
        <div>WhatsApp Group</div>
        <div class="description">Diskusi dan info</div>
    </a>
    <a href="https://t.me/example" target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/8/82/Telegram_logo.svg" alt="Telegram">
        <div>Telegram Group</div>
        <div class="description">Pengumuman cepat</div>
    </a>
    <a href="https://instagram.com/example" target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="Instagram">
        <div>Instagram</div>
        <div class="description">Postingan terbaru</div>
    </a>
    <a href="https://facebook.com/groups/example" target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/Facebook_f_logo_%282019%29.svg" alt="Facebook">
        <div>Facebook Group</div>
        <div class="description">Komunitas kami</div>
    </a>
</div>

<h1 class="page-title">Dashboard</h1>

<div class="dashboard-container">
    <div class="dashboard-card">

        @php
            use App\Models\User;
            use App\Models\Mahasiswa;
            use App\Models\Jurusan;
            use App\Models\Matakuliah;
            use App\Models\Dosen;
            use App\Models\Jadwal;
            use App\Models\Krs;
            use Carbon\Carbon;

            $role = session('user_role');
        @endphp

        @if($role === 'admin')
            <h1 class="page-title">Ringkasan Sistem</h1>

            <style>
                .stats-grid { display:flex; gap:12px; flex-wrap:wrap; margin-top:12px; }
                .stat-card { background:#f8fafc; padding:12px 14px; border-radius:8px; border:1px solid #e5e7eb; width:160px; text-decoration:none; color:inherit }
                .stat-card .stat-title { font-size:13px; color:#555; }
                .stat-card .stat-value { font-size:22px; font-weight:700; margin-top:6px; }
            </style>

            <div class="stats-grid">
                <a href="{{ route('users.index') }}" class="stat-card">
                    <div class="stat-title"><i class="fa-solid fa-users"></i> Pengguna</div>
                    <div class="stat-value">{{ User::count() }}</div>
                </a>
                <a href="{{ route('mahasiswa.index') }}" class="stat-card">
                    <div class="stat-title"><i class="fa-solid fa-user-graduate"></i> Mahasiswa</div>
                    <div class="stat-value">{{ Mahasiswa::count() }}</div>
                </a>
                <a href="{{ route('jurusan.index') }}" class="stat-card">
                    <div class="stat-title"><i class="fa-solid fa-book"></i> Jurusan</div>
                    <div class="stat-value">{{ Jurusan::count() }}</div>
                </a>
                <a href="{{ route('matakuliah.index') }}" class="stat-card">
                    <div class="stat-title"><i class="fa-solid fa-list-check"></i> Matakuliah</div>
                    <div class="stat-value">{{ Matakuliah::count() }}</div>
                </a>
                <a href="{{ route('dosen.index') }}" class="stat-card">
                    <div class="stat-title"><i class="fa-solid fa-chalkboard-teacher"></i> Dosen</div>
                    <div class="stat-value">{{ Dosen::count() }}</div>
                </a>
                <a href="{{ route('jadwal.index') }}" class="stat-card">
                    <div class="stat-title"><i class="fa-solid fa-calendar-days"></i> Jadwal</div>
                    <div class="stat-value">{{ Jadwal::count() }}</div>
                </a>
            </div>

        @elseif($role === 'mahasiswa')
            <h1 class="page-title">KRS & Jadwal Saya</h1>

            @php
                $myKrs = Krs::with('matakuliah')->where('user_id', session('user_id'))->get();
                $totalSks = $myKrs->sum(function($k){ return $k->matakuliah->sks ?? 0; });
                $matIds = $myKrs->pluck('matakuliah_id')->toArray();
                $upcoming = [];
                if(count($matIds)) {
                    $upcoming = Jadwal::with('dosen','matakuliah')
                        ->whereIn('id_matakuliah', $matIds)
                        ->orderBy('hari')
                        ->orderBy('jam_mulai')
                        ->limit(5)
                        ->get();
                }
            @endphp

            <p>Total mata kuliah terdaftar: <strong>{{ $myKrs->count() }}</strong> &nbsp;—&nbsp; Total SKS: <strong>{{ $totalSks }}</strong></p>

            <table style="margin-top:10px; width:100%; border-collapse:collapse">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:6px">Kode MK</th>
                        <th style="text-align:left; padding:6px">Mata Kuliah</th>
                        <th style="text-align:center; padding:6px">SKS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myKrs as $k)
                        @php
                            $jamMulai = $k->matakuliah->jadwal ? Carbon::parse($k->matakuliah->jadwal->jam_mulai)->format('H:i') : '-';
                            $jamSelesai = $k->matakuliah->jadwal ? Carbon::parse($k->matakuliah->jadwal->jam_selesai)->format('H:i') : '-';
                        @endphp
                        <tr>
                            <td style="padding:6px">{{ $k->matakuliah->kode_matakuliah ?? '-' }}</td>
                            <td style="padding:6px">{{ $k->matakuliah->nama_matakuliah ?? '-' }}</td>
                            <td style="text-align:center; padding:6px">{{ $k->matakuliah->sks ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="padding:6px; text-align:center;">Belum ada KRS terdaftar</td></tr>
                    @endforelse
                </tbody>
            </table>

            <h3 style="margin-top:12px; margin-bottom:6px">Jadwal Terdekat</h3>
            @if(count($upcoming))
                <ul class="feature-list">
                    @foreach($upcoming as $j)
                        @php
                            $jamMulai = $j->jam_mulai ? Carbon::parse($j->jam_mulai)->format('H:i') : '-';
                            $jamSelesai = $j->jam_selesai ? Carbon::parse($j->jam_selesai)->format('H:i') : '-';
                        @endphp
                        <li>
                            <strong>{{ $j->hari }} {{ $jamMulai }} - {{ $jamSelesai }}</strong> — {{ $j->matakuliah->nama_matakuliah ?? '-' }} ({{ $j->dosen->nama_dosen ?? '-' }})
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="note-text">Tidak ada jadwal terdaftar untuk matakuliah Anda.</p>
            @endif

        @else
            <p>
                Dashboard ini digunakan sebagai pusat akses
                Sistem Informasi Akademik. Silakan login untuk melihat informasi yang relevan.
            </p>
        @endif

    </div>
</div>

<div id="popup" class="popup-overlay" style="display: none;">
    <div class="popup-content">
        <button class="close-btn" onclick="closePopup()">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <a href="https://youtube.com/shorts/bY8kzSomsCo?si=FilrgedLVjoCzowk" target="_blank">
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/42/YouTube_icon_%282013-2017%29.png" alt="YouTube">
            <div class="description">Lihat video terbaru kami di YouTube.</div>
        </a>
        <table style="width: 100%; margin-top: 10px; border-collapse: collapse;">
            <tr>
                <td style="text-align: left; font-size: 12px; color: #555;">Channel:</td>
                <td style="text-align: right; font-size: 12px; color: #555;">Akademik Official</td>
            </tr>
            <tr>
                <td style="text-align: left; font-size: 12px; color: #555;">Subscribers:</td>
                <td style="text-align: right; font-size: 12px; color: #555;">1M+</td>
            </tr>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const popup = document.getElementById('popup');
        popup.style.display = 'flex';

        popup.addEventListener('click', function(event) {
            if (event.target === popup) {
                closePopup();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closePopup();
            }
        });
    });

    function closePopup() {
        const popup = document.getElementById('popup');
        popup.style.animation = 'fadeOutBackground 0.5s forwards, slideOutToTop 0.5s forwards';
        setTimeout(() => {
            popup.style.display = 'none';
        }, 500);
    }
</script>

@endsection
