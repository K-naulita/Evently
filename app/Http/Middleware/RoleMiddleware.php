<?php
// Daftarkan alias di bootstrap/app.php:
//   $middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
// Pemakaian: role:admin  atau  role:staff,organizer,admin
namespace App\Http\Middleware;

use Closure;

class RoleMiddleware
{
    public function handle($request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        abort_unless($user && in_array($user->role->role_name, $roles, true), 403);
        return $next($request);
    }
}
