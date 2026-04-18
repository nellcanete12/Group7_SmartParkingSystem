<?php

namespace App\Http\Middleware;

use App\Models\DeviceToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeviceTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-Device-Token');

        if (!$token) {
            return response()->json(['error' => 'Device token missing'], 401);
        }

        $deviceToken = DeviceToken::where('token', $token)->first();

        if (!$deviceToken || !$deviceToken->isActive()) {
            return response()->json(['error' => 'Invalid or inactive device token'], 401);
        }

        $deviceToken->updateLastUsed();
        $request->merge(['device_token' => $deviceToken]);

        return $next($request);
    }
}
