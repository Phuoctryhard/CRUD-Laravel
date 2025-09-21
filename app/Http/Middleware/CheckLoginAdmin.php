<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLoginAdmin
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
        echo "Check authen login admin </br>";
        if(!$this->IsLogin()){
            return redirect(route('home'));
        };
        return $next($request);
    }
     // Hàm check login
    public function IsLogin()
    {
        // Ở đây bạn có thể thay bằng logic thực sự
        // ví dụ: return Auth::check();
        return false;
    }
   
}


