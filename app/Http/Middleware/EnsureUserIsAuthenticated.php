<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAuthenticated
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

        // if (!auth()->check()) {
        //     $previous = url()->previous();
        //     if ($previous == url()->current()) {
        //         return redirect()->back()->with('error', 'กรุณาเข้าสู่ระบบก่อนใช้งาน');
        //     }
        //     return redirect()->back()->with('error', 'กรุณาเข้าสู่ระบบก่อนใช้งาน');
        // }

                // if ($type == "pm") {
                //     return redirect()->route('loginPM.view')->with('error', 'กรุณาเข้าสู่ระบบก่อนใช้งาน');
                // } elseif ($type == "maintenance") {
                //     return redirect()->route('login_ITmaintenance')->with('error', 'กรุณาเข้าสู่ระบบก่อนใช้งาน');
                // } elseif ($type == "itservice") {
                //     return redirect()->route('login_it_service')->with('error', 'กรุณาเข้าสู่ระบบก่อนใช้งาน');
                // }

            // $type = $request->cookie('type-login');
            // dd($type);
            // exit();

        if (!session()->has('user_id')) {
            $previous = url()->previous();

            //  dd($previous);
            if ($previous == url()->current()) {
                return redirect()->back()->with('error', 'กรุณาเข้าสู่ระบบก่อนใช้งาน');
            }
            return redirect()->back()->with('error', 'กรุณาเข้าสู่ระบบก่อนใช้งาน');
        }
        return $next($request);
    }
}
