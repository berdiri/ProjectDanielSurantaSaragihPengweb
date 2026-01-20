<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles)
    {
        $userRole = session('user_role');

        if (!$userRole) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $allowed = array_map('trim', explode('|', $roles)); // allow 'admin' or 'mahasiswa', or 'admin|mahasiswa'

        if (!in_array($userRole, $allowed)) {
            return redirect('/dashboard')->with('error', 'Akses ditolak');
        }

        return $next($request);
    }
}
