<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Sistem | Auth</title>

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        /* BACKGROUND */
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 16px;
            background: linear-gradient(135deg, #1e3c72, #204079);
        }

        /* CARD */
        .auth-card {
            width: 100%;
            max-width: 640px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 8px 28px rgba(0,0,0,0.18);
            animation: cardPop .6s ease forwards;
        }

        @keyframes cardPop {
            from { opacity: 0; transform: scale(.95); }
            to { opacity: 1; transform: scale(1); }
        }

        /* LEFT PANEL */
        .auth-left {
            width: 42%;
            background-image: url('{{ asset('images/LogoAkademik.png') }}');
            background-size: cover;
            background-position: center;
        }

        /* RIGHT PANEL */
        .auth-right {
            width: 58%;
            padding: 28px 26px;
        }

        .auth-right h2 {
            font-size: 22px;
            margin-bottom: 16px;
            text-align: center;
        }

        label {
            font-size: 13px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 7px;
            border: 1px solid #ccc;
            margin: 6px 0 14px;
            font-size: 13px;
            background: #f8f8f8;
        }

        input:focus {
            outline: none;
            border-color: #0077b6;
            background: #fff;
        }

        .btn {
            width: 100%;
            padding: 11px;
            border: none;
            background: #0077b6;
            color: #fff;
            font-weight: 600;
            border-radius: 7px;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }

        .btn:hover {
            background: #005f87;
        }

        .link {
            text-align: center;
            font-size: 13px;
            margin-top: 12px;
        }

        .link a {
            color: #0077b6;
            font-weight: 600;
            text-decoration: none;
        }

        .alert {
            padding: 10px;
            background: #fde7e7;
            color: #b91c1c;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 12px;
            font-size: 13px;
        }

        /* COPYRIGHT */
        .copyright {
            margin-top: 14px;
            font-size: 12px;
            color: rgba(255,255,255,.85);
            text-align: center;
        }

        /* TABLET */
        @media (max-width: 768px) {
            .auth-card {
                flex-direction: column;
            }

            .auth-left {
                width: 100%;
                height: 160px;
            }

            .auth-right {
                width: 100%;
                padding: 24px;
            }
        }

        /* HP */
        @media (max-width: 480px) {
            .auth-left {
                display: none;
            }

            .auth-card {
                max-width: 360px;
            }

            .auth-right h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<div class="auth-card">
    <div class="auth-left"></div>

    <div class="auth-right">
        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div style="padding:10px;background:#e6f4ea;color:#166534;border-radius:6px;text-align:center;margin-bottom:12px;font-size:13px">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</div>

<div class="copyright">
    © {{ date('Y') }} <strong>Portal Sistem Akademik</strong>. All Rights Reserved.<br>
    Developed by <strong>Daniel Suranta Saragih.</strong>
</div>

</body>
</html>
