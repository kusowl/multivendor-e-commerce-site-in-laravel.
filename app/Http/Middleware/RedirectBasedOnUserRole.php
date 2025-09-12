<?php

namespace App\Http\Middleware;

use App\Roles;
use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $role = Auth::user()->role;
            ds($role);
            $route = match ($role) {
                Roles::Admin->value => route('dashboard.admin'),
                Roles::Customer->value => route('dashboard.customer'),
                Roles::Vendor->value => route('dashboard.vendor'),
                Roles::DeliveryPartner->value => route('dashboard.partner'),
                default => abort(403, 'Unauthorized role')
            };
            ds($route);

            return redirect($route);
        }

        return $next($request);
    }
}
