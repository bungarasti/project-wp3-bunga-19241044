<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSupplier
{
    /**
     * Handle an incoming request.
     * Shortcut untuk memastikan user adalah supplier yang active
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isSupplier()) {
            abort(403, 'Supplier access only.');
        }

        if (!$user->isActive()) {
            return redirect()->route('login')
                ->with('error', 'Your supplier account is not active yet.');
        }

        return $next($request);
    }
}
