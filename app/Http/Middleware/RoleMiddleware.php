<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Allow the request only when the authenticated user has one of the given roles.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (in_array($user->role, $roles, true)) {
            return $next($request);
        }

        $message = 'You are not authorized to access this page.';

        // Avoid a redirect loop when there is no usable "back" page, i.e. the
        // visitor typed this URL directly instead of following a link.
        if (url()->previous() === $request->fullUrl()) {
            return redirect('/')->with('error', $message);
        }

        return back()->with('error', $message);
    }
}
