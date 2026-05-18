<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserOwnsResource
{
    public function handle(Request $request, Closure $next): Response
    {
        $entry = $request->route('entry');

        if ($entry && $entry->user_id !== Auth::id()) {
            abort(403, 'You do not have permission to access this resource.');
        }

        return $next($request);
    }
}
