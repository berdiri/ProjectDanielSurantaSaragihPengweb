@extends('layouts.auth-layout')

@section('content')

<h2 class="page-title"
    style="text-align:center; font-size:2rem; font-weight:bold; margin-bottom:20px; animation: fadeIn 1s ease-in-out;">
    LOGIN
</h2>

<form action="/login" method="POST"
      style="max-width:400px; margin:0 auto; padding:20px; border-radius:10px;
             box-shadow:0 4px 6px rgba(0,0,0,0.1); animation: slideIn 1s ease-in-out;">
    @csrf

    <label style="font-weight:bold;">Email</label>
    <input type="email" name="email" required
           style="width:100%; padding:10px; margin-bottom:15px;
                  border:1px solid #ccc; border-radius:5px;">

    <label style="font-weight:bold;">Password</label>
    <div style="position: relative; margin-bottom:15px;">
        <input type="password" name="password" id="password" required
               style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">

        <i class="bi bi-eye-slash"
           id="togglePassword"
           style="
                position: absolute;
                top: 50%;
                right: 10px;
                transform: translateY(-50%);
                cursor: pointer;
           ">
        </i>
    </div>

    <button type="submit" class="btn"
            style="width:100%; padding:10px; background-color:#007bff;
                   color:white; border:none; border-radius:5px;
                   font-size:1rem; cursor:pointer;">
        <i class="bi bi-box-arrow-in-right"></i>
        Log In
    </button>

    @if(!session('logged_in'))
    <div class="link" style="text-align:center; margin-top:15px;">
        Don’t have an account?
        <a href="/register" style="color:#007bff; text-decoration:none;">Signup</a>
    </div>
    @endif
</form>

{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- POPUP: AKUN SUDAH ADA --}}
@if(session('already_account'))
<script>
    Swal.fire({
        icon: 'info',
        title: 'Akun Sudah Ada',
        text: 'Anda sudah punya akun, silakan login.',
        confirmButtonColor: '#3085d6',
        customClass: {
            popup: 'small-popup animated fadeInDown'
        }
    });
</script>
@endif

{{-- POPUP: LOGIN GAGAL --}}
@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal',
        text: '{{ session('error') }}',
        confirmButtonColor: '#d33',
        customClass: {
            popup: 'small-popup animated shake'
        }
    });
</script>
@endif

{{-- POPUP: REGISTRASI BERHASIL --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        confirmButtonColor: '#28a745',
        customClass: {
            popup: 'small-popup animated fadeInUp'
        }
    });
</script>
@endif

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password'
            ? 'text'
            : 'password';

        passwordInput.setAttribute('type', type);
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* Add animations for SweetAlert popups */
.animated {
    animation-duration: 0.5s;
    animation-fill-mode: both;
}

.small-popup {
    width: 400px !important;
    max-width: 90%;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes shake {
    10%, 90% {
        transform: translateX(-1px);
    }
    20%, 80% {
        transform: translateX(2px);
    }
    30%, 50%, 70% {
        transform: translateX(-4px);
    }
    40%, 60% {
        transform: translateX(4px);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

@endsection
