<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** /api/ai/* — RS-CODE AI agentinin Bearer token yoxlaması */
class AiTasksToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) config('services.ai_tasks.token');

        if ($token === '' || !hash_equals($token, (string) $request->bearerToken())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
