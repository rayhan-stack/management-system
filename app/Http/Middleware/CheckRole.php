<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if(!$request->user()) {
            return response()->json([
                "message" => "anda belum memiliki akun silaka login terlebih dahulu",
            ],401);
        }

        if(!in_array($request->user()->role,$roles)) {
           return response()->json([
            "message" => "anda tidak memiliki hak akses untuk halaman ini",
            ],403);
        }

        return $next($request);

    }
}
