@extends('layouts.auth-layout')

@section('content')

<h2 class="page-title" style="text-align:center; font-size:2rem; font-weight:bold; margin-bottom:20px; animation: fadeIn 1s ease-in-out;">SIGNUP</h2>

<form action="/register" method="POST" style="max-width:400px; margin:0 auto; padding:20px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1); animation: slideIn 1s ease-in-out;">
    @csrf

    <label style="font-weight:bold;">Nama Lengkap</label>
    <input type="text" name="name" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">

    <label style="font-weight:bold;">Email</label>
    <input type="email" name="email" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">

    <label style="font-weight:bold;">Password</label>
    <div style="position: relative; margin-bottom:15px;">
        <input type="password" name="password" id="password" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">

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

    <button type="submit" class="btn" style="width:100%; padding:10px; background-color:#28a745; color:white; border:none; border-radius:5px; font-size:1rem; cursor:pointer; transition:background-color 0.3s;">
        <i class="bi bi-person-plus"></i>
        Register
    </button>

    @if(!session('logged_in'))
    <div class="link" style="text-align:center; margin-top:15px;">
        Already have an account? <a href="/login" style="color:#28a745; text-decoration:none;">Login</a>
    </div>
    @endif
</form>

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
</style>

@endsection
