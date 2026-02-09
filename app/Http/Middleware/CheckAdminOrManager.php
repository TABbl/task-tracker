<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class CheckAdminOrManager
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || (!$user->isAdmin() && !$user->isManager())) {
            abort(403, 'Только администраторы и менеджеры могут выполнять это действие');
        }
        return $next($request);
    }
}
