<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
class IsBlogger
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
        if (Auth::check()) {
            if(Auth::user()->isBlogger()){
                return $next($request);
            }
            abort(404);
        }
        return redirect()->guest(route('user.login'));
    }
}
