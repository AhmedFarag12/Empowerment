<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckEmailVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $client = Auth::guard('client')->user();
        if ( $client && is_null($client->email_verified_at) ) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Email not verified. Please verify your email to continue.',
            ], 403);
        }

        return $next($request);
    }
}
