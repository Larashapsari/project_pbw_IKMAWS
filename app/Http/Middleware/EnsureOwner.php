<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwner
{
    /**
     * Hanya owner yang boleh lewat. Pegawai akan ditolak (403).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('owner')->check()) {
            return $next($request);
        }

        abort(403, 'Halaman ini hanya bisa diakses oleh Owner.');
    }
}
