<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (auth()->guard($guard)->check()) {
                $user = auth()->user();
                
                // Get first accessible route based on permissions
                $firstRoute = $this->getFirstAccessibleRoute($user);
                
                return redirect($firstRoute);
            }
        }

        return $next($request);
    }

    /**
     * Get the first accessible route for the user based on their permissions
     */
    private function getFirstAccessibleRoute($user): string
    {
        // Admin always goes to dashboard
        if ($user->role === 'admin') {
            return route('dashboard');
        }

        // For staff, check permissions and redirect to first accessible menu
        $permissions = $user->permissions ?? [];

        if (isset($permissions['manage_menus']) && $permissions['manage_menus']) {
            return route('admin.menus.index');
        }

        if (isset($permissions['manage_categories']) && $permissions['manage_categories']) {
            return route('admin.categories.index');
        }

        if (isset($permissions['manage_orders']) && $permissions['manage_orders']) {
            return route('admin.orders.index');
        }

        if (isset($permissions['manage_payments']) && $permissions['manage_payments']) {
            return route('admin.payments.index');
        }

        if (isset($permissions['manage_tables']) && $permissions['manage_tables']) {
            return route('admin.tables.index');
        }

        if (isset($permissions['access_reports']) && $permissions['access_reports']) {
            return route('admin.reports.transaction');
        }

        // Default fallback to dashboard if no permissions
        return route('dashboard');
    }
}
