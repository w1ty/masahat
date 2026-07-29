<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainerLoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('trainer')->check()) {
            return redirect('/teacher/dashboard');
        }
        return view('auth.trainer-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'phone.required'    => 'رقم الهاتف مطلوب.',
            'password.required' => 'كلمة المرور مطلوبة.',
        ]);

        // Check if employee exists and is a trainer
        $trainer = Employee::where('phone', $request->phone)
            ->where('employee_type', 'مدرب')
            ->first();

        if (!$trainer) {
            return back()->withErrors([
                'phone' => 'حساب المدرب غير موجود أو ليس لديك صلاحية الدخول.',
            ])->withInput($request->only('phone'));
        }

        if (Auth::guard('trainer')->attempt([
            'phone' => $request->phone,
            'password' => $request->password,
            'employee_type' => 'مدرب',
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect('/teacher/dashboard')->with('success', 'مرحباً بعودتك أستاذ ' . $trainer->full_name);
        }

        return back()->withErrors([
            'phone' => 'رقم الهاتف أو كلمة المرور غير صحيحة.',
        ])->withInput($request->only('phone'));
    }

    public function logout(Request $request)
    {
        Auth::guard('trainer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/teacher/login');
    }
}
