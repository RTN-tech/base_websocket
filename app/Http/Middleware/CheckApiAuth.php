<?php

namespace App\Http\Middleware;

use App\Models\Campagne;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckApiAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        auth()->setUser(auth('api')->user());
        $c_campagne = Campagne::getDefault();

        if(!$c_campagne)
            return new JsonResponse([
                "status" => "error",
                "message" => "Aucunne campagne."
            ], 400);

        $request->merge(["current_campagne" => $c_campagne]);
        return $next($request);
    }
}
