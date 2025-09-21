<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
class IsRmd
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
            if(Auth()->user()->isRmd()){
                return $next($request);
            }
            abort(404);
        }
        return redirect()->guest(route('user.login'));
    }
}
