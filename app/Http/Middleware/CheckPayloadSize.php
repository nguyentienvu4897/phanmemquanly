<?php

namespace App\Http\Middleware;

use Closure;

class CheckPayloadSize
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        $payload_size = $request->server('CONTENT_LENGTH');
        $max_size = 30000000; // Giới hạn kích thước 1MB

        if ($payload_size > $max_size) {
            return response()->json(['message' => 'Dữ liệu gửi lên quá lớn', 'success' => false]);
        }

        return $next($request);
    }
}
