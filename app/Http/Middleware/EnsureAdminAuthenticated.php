<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    /**
     * Izinkan akses jika login sebagai owner ATAU sebagai pegawai.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('owner')->check()) {
            Auth::shouldUse('owner');
            return $next($request);
        }

        if (Auth::guard('pegawai')->check()) {
            Auth::shouldUse('pegawai');
            return $next($request);
        }

        return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
    }
}
