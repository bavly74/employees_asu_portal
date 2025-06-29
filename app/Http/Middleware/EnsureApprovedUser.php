<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureApprovedUser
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
        if(Auth::check() && auth()->user()->role==2 && auth()->user()->student->approved != 1) {
            Auth::logout(); 
            return redirect()->route('student.login')->withErrors([
                'email' => 'لم يتم تفعيل حسابك بعد. الرجاء الانتظار حتى يتم مراجعته.',
            ]);
        }
        return $next($request);
    }
}
