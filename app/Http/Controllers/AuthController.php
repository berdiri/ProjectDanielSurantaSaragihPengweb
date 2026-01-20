<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function loginPage()
    {
        if (session('logged_in')) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    public function registerPage()
    {
        // JIKA SUDAH LOGIN (ADMIN / MAHASISWA)
        if (session('logged_in')) {
            return redirect('/login')
                ->with('already_account', true);
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        // CEK EMAIL SUDAH ADA ATAU BELUM
        $userExist = User::where('email', $request->email)->first();

        if ($userExist) {
            return redirect('/login')
                ->with('already_account', true);
        }

        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'level'    => 'mahasiswa',
        ]);

        return redirect('/login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function login(Request $request)
    {
        if (session('logged_in')) {
            return redirect('/dashboard');
        }

        $request->validate([
            'email'    => 'required',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email atau password salah');
        }

        session([
            'logged_in' => true,
            'user_id'   => $user->id,
            'user_name' => $user->name,
            'user_role' => $user->level,
        ]);

        return redirect('/dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
