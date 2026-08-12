<?php

namespace App\Http\Middleware;

use App\Enums\Teams\TeamUserRoleEnum;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class Role extends Middleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        /** @var User $user */
        $user = $request->user();
        if (! $user) {
            abort(403, 'Unauthorized access');
        }
        foreach ($roles as $role) {
            if ($user->role === TeamUserRoleEnum::getValueByName($role)) {
                return $next($request);
            }
        }
        $roleNames = implode(', ', $roles);
        abort(403, "Access denied, roles required: {$roleNames}");
    }
}
