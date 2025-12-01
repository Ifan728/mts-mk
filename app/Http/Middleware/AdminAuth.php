<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kalau BELUM login admin -> lempar ke halaman login admin
        if (!session('is_admin')) {
            return redirect()
                ->route('admin.login.form')
                ->with('error', 'Silakan login sebagai admin.');
        }

        // Kalau SUDAH login admin -> lanjut ke halaman admin
        return $next($request);
    }
}
