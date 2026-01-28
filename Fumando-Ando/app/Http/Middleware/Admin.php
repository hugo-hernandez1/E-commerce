<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Admin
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
        try{
            if ($this->isAdmin() == false){
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        }catch(\Exception $e){
            return redirect()->route('login');
        }
    }

    public static function isAdmin()
    {
            if (Auth::user()->type == "Admin" ) {
                return true;
            }else{
                return false;
            }
            
    }
}
