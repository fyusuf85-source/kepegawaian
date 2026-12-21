<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAttendanceDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('services.attendance_device.token');
        $provided = (string) $request->bearerToken();
        abort_if($expected === '' || ! hash_equals($expected, $provided), 401, 'Token perangkat tidak valid.');
        return $next($request);
    }
}
