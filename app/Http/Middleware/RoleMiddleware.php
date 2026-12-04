<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        if (!in_array(auth()->user()->role, $roles)) {
            // Jika role tidak sesuai, arahkan ke dashboard masing-masing atau halaman forbidden
            if (auth()->user()->role === 'admin') {
                return redirect('admin/dashboard');
            } elseif (auth()->user()->role === 'staf') {
                return redirect('staf/dashboard');
            } else {
                return redirect('dashboard'); // Untuk pelanggan
            }
        }

        return $next($request);
    }
}
