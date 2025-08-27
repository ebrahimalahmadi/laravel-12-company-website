<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthenticated
{
    // public function handle(Request $request, Closure $next)
    // {
    //     if (Auth::check()) {

    //         // return redirect()->route('admin.login');
    //         if (auth()->user()->email === "admin@gmail.com") {
    //             # code...
    //             return $next($request);
    //         }
    //         return request()->json([
    //             "massage" => "Access Not Proper!",
    //             403,
    //         ]);
    //     }

    //     // return request()->json([
    //     //     "massage" => "you don't have access",
    //     //     401,
    //     // ]);
    //     return redirect()->route('login');
    // }
}
