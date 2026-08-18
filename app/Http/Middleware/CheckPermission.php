<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        $user = auth()->user();

        if (!$user || !$this->hasPermission($user, $permissions)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }

    private function hasPermission($user, $permissions)
    {
        // Decode JSON string from the database
        $userPermissions = json_decode($user->permissions, true);

        // If the user has no permissions assigned, return false
        if (!is_array($userPermissions)) {
            return false;
        }

        // If user is admin or has wildcard access (*), grant full access
        if ($user->role === 'admin' || in_array('all', $userPermissions)) {
            return true;
        }

        // Check if the user has any of the required permissions
        return !empty(array_intersect($userPermissions, $permissions));
    }
}
