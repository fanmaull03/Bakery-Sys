<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // import untuk metode role

class RoleRedirect
{
    public function handle(Request $request, Closure $next)
    {
        /** @var User|null $user */
        $user = Auth::user();
        $path = $request->path();

        // Kalau belum login biarkan middleware Authenticate yang handle
        if (!$user) {
            return $next($request);
        }

        // ===== REDIRECT BASED ON ROLE =====

        // ===== ADMIN =====
        if ($user->isAdmin()) {
            if ($path === 'admin' || $path === 'admin/dashboard') {
                return redirect('/admin/admin-home');
            }
            if (str_starts_with($path, 'produksi') || str_starts_with($path, 'kasir')) {
                // Admin tidak di panel lain → kembalikan ke home admin
                return redirect('/admin/admin-home');
            }
        } elseif ($user->isStaffProduksi()) {
            // ===== STAFF PRODUKSI =====
            if (str_starts_with($path, 'admin') || str_starts_with($path, 'kasir')) {
                return redirect('/produksi/dashboard'); // langsung ke dashboard produksi
            }
        } elseif ($user->isKasir()) {
            // ===== KASIR =====
            if (str_starts_with($path, 'admin') || str_starts_with($path, 'produksi')) {
                return redirect('/kasir/dashboard'); // redirect ke dashboard kasir (alias to Filament page)
            }
            // Jangan redirect jika sudah di root kasir atau path kasir lainnya
        }

        return $next($request);
    }
}
