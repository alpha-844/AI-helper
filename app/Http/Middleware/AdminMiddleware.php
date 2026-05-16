<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Only allow users with role === 'admin' to proceed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // if (!$user || $user->role !== 'admin') {
        if (!$user || $user->role !== \App\Enums\UserRole::ADMIN) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Unauthorized. Admin access required.',
                ], 403);
            }

            abort(403, 'Unauthorized. Admin access required.');
        }

        return $next($request);
    }
}
