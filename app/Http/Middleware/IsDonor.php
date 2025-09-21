<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
class IsDonor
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
            if(Auth()->user()->isDonor()){
                return $next($request);
            }
            abort(404);
        }
        return redirect()->guest(route('user.register',['type'=>'donor']));
    }
}
