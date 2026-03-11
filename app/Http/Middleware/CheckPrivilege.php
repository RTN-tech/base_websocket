<?php

namespace App\Http\Middleware;

use App\Models\UserGroup;
use Closure;
use Illuminate\Http\Request;

class CheckPrivilege
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Si l'utilisateur est DNA, il a accès à tout
        if ($user && $user->isDNA()) {
            return $next($request);
        }

        $route_name = $request->route()->getName();
        if (!in_array($route_name, $request->user()->accepted_routes))
            return back()->with('message.error', "Vous n'êtes pas autorisé(e) à accéder à cette page ou à effectuer cette action, Contactez votre administrateur.");

        return $next($request);
    }

}
