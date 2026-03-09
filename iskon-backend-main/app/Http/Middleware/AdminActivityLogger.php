<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminActivityLogger
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }

//     public function handle($request, Closure $next)
// {
//     $response = $next($request);

//     if (
//         auth('admin')->check() &&
//         in_array($request->method(), ['POST','PUT','PATCH','DELETE'])
//     ) {
//         activity('admin')
//             ->causedBy(auth('admin')->user())
//             ->withProperties([
//                 'url'    => $request->fullUrl(),
//                 'method' => $request->method(),
//                 'route'  => optional($request->route())->getName(),
//                 'data'   => collect($request->except(['password','password_confirmation']))->toArray(),
//                 'ip'     => $request->ip(),
//             ])
//             ->log('admin_action');
//     }

//     return $response;
// }

}
