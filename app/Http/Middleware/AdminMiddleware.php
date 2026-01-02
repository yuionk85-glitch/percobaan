<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // <-- Import Facade Auth

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Menggunakan Facade Auth untuk 'check'
        if (!Auth::check()) {
            return redirect('/dashboard')->with('error', 'Akses Ditolak.');
        }

        // 2. Menggunakan DocBlock untuk men-type hint user object
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Cek role
        if ($user->role == 1) {
            return $next($request);
        }

        return redirect('/dashboard')->with('error', 'Akses Ditolak. Anda tidak memiliki izin Admin.');
    }
}