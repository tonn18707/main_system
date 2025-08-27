<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if ($request->expectsJson()) {
            // ถ้าคำขอเป็น JSON (AJAX)
            return redirect()->back()->with('error','กรุณาเข้าสู่ระบบก่อนใช้งาน');
        } else {
            // ถ้าคำขอไม่ใช่ JSON
            return redirect()->back()->with('error','กรุณาเข้าสู่ระบบก่อนใช้งาน');
        }
    }
}
