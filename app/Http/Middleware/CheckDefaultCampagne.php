<?php

namespace App\Http\Middleware;

use App\Models\Campagne;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckDefaultCampagne
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $c_campagne = Session::get("current_campagne");

        if(!$c_campagne && $campagne = Campagne::getDefault()) {
            $request->session()->put("current_campagne", $campagne);
            return redirect()->route($request->route()->getName());
        }

        $request->merge(["current_campagne" => $c_campagne]);
        return $next($request);
    }
}
