<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStatus
{
    /**
     * Handle an incoming request.
     * Memastikan user memiliki status 'active'
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Jika user tidak memiliki kolom status (untuk backward compatibility)
        if (!isset($user->status)) {
            return $next($request);
        }

        // Check status
        if ($user->status === 'pending') {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Your account is pending approval. Please wait for admin approval.');
        }

        if ($user->status === 'rejected') {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Your account has been rejected. Reason: ' . ($user->rejection_reason ?? 'Not specified'));
        }

        if ($user->status === 'suspended') {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Your account has been suspended. Please contact administrator.');
        }

        if ($user->status !== 'active') {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Your account is not active. Please contact administrator.');
        }

        return $next($request);
    }
}
