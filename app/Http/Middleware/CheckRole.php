<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Tambahkan ini

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login'); // Redirect ke halaman login jika belum login
        }

        $user = Auth::user();

        // Periksa apakah peran pengguna ada di dalam daftar peran yang diizinkan
        if (!in_array($user->role, $roles)) {
            // Jika peran tidak diizinkan, kembalikan response 403 Forbidden atau redirect
            // Anda bisa menyesuaikannya, misalnya redirect ke halaman dashboard atau error page
            // return abort(403, 'Unauthorized action.');
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.'); // Contoh redirect
        }

        return $next($request);
    }
}