<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || ($request->user()->role !== 'staff' && $request->user()->role !== 'admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses sebagai staff',
            ], 403);
        }

        return $next($request);
    }
}
