<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Debug information
        \Log::info('RoleMiddleware Debug:', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'required_roles' => $roles,
            'url' => $request->url(),
            'method' => $request->method()
        ]);
        
        // Check if user has any of the required roles (case-insensitive)
        $userRole = strtolower($user->role);
        $requiredRoles = array_map('strtolower', $roles);
        
        if (!in_array($userRole, $requiredRoles)) {
            \Log::error('Role Access Denied:', [
                'user_role' => $user->role,
                'required_roles' => $roles,
                'user_id' => $user->id
            ]);
            
            abort(403, 'Unauthorized. Your role: ' . $user->role . '. Required roles: ' . implode(', ', $roles));
        }

        return $next($request);
    }
}