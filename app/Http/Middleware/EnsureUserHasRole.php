<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null || !in_array($user->role->value, $roles, true)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki hak akses untuk modul ini.');
        }

        return $next($request);
    }
}