<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiAgentIpAddressVerify
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->currentAccessToken()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $token = $user->currentAccessToken();

        // Check User-Agent
        if ($token->user_agent && $token->user_agent !== $request->header('User-Agent')) {
            // $token->delete(); // Invalidate token
            return response()->json(['message' => 'Token expired due to device change'], 401);
        }

        // Check IP Address
        if ($token->ip_address && $token->ip_address !== $request->ip()) {
            return response()->json(['message' => 'IP address mismatch'], 401);
        }

        return $next($request);
    }
}
