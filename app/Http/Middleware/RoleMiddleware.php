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
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if (!in_array($request->user()->role, $roles)) {
            \Illuminate\Support\Facades\Log::error('Role Middleware Failure', [
                'user_id' => $request->user()->id,
                'user_role' => $request->user()->role,
                'required_roles' => $roles,
                'comparison' => in_array($request->user()->role, $roles) ? 'true' : 'false'
            ]);
            abort(403, 'Unauthorized access to sector ' . strtoupper(implode('|', $roles)));
        }

        return $next($request);
    }
}
