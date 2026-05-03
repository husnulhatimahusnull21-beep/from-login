<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckMhsCookie
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah browser memiliki cookie 'mhs_session'
        if (!$request->hasCookie('mhs_session')) {
            return redirect('/login')->with('error', 'Akses ditolak! Silakan login mahasiswa.');
        }

        return $next($request);
    }
}