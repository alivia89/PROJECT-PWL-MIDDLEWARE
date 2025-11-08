<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Kasir
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        // Ganti 'usertype' jadi 'role' jika kamu pakai 'role'
        if (Auth::user()->role == 'kasir') {
            return $next($request);
        }

        // JIKA BUKAN KASIR (misal: admin)
        // INI PERBAIKANNYA: Jangan return back(), tapi redirect ke 'home'
        return redirect(route('home'))->with('error', 'Akses Ditolak. Anda bukan Kasir.');
    }
}