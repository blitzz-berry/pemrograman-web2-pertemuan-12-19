<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Pertemuan 14: batasi halaman berdasarkan role akun yang sedang login.
class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort_unless($request->user()?->role === $role, 403, 'Akses ditolak.');

        return $next($request);
    }
}
