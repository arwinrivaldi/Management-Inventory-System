<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyImsAgentToken
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token =$request->bearerToken();
        $expectedToken = config('services.imsagent.api_key');

        if (
            !$token ||
            !$expectedToken ||
            !hash_equals($expectedToken, $token)
        ) {
            return response()->json([
                'success' => true,
                "message" => 'Unauthorized. Invalid API Token.',
            ], 401);
        }

        return $next($request);
    }
}
