<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsTrainer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('trainer')->check() || Auth::guard('trainer')->user()->employee_type !== 'مدرب') {
            return redirect('/teacher/login')->with('error', 'يجب تسجيل الدخول كمدرب للوصول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}
