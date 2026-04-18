<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomer
{
    /**
     * Handle an incoming request.
     * Shortcut untuk memastikan user adalah customer yang active
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isCustomer()) {
            abort(403, 'Customer access only.');
        }

        if (!$user->isActive()) {
            return redirect()->route('login')
                ->with('error', 'Your customer account is not active yet.');
        }

        return $next($request);
    }
}
