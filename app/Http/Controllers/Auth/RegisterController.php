<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        if (Auth::guard('web')->check()) {
            return redirect('/');
        }
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name'             => ['required', 'string', 'max:255'],
            'phone'                 => ['required', 'string', 'regex:/^(\+218|09)\d{8}$/', 'unique:students,phone'],
            'email'                 => ['nullable', 'string', 'email', 'max:255', 'unique:students,email'],
            'gender'                => ['required', 'in:ذكر,أنثى'],
            'dob'                   => ['required', 'date', 'before:today'],
            'address'               => ['required', 'string', 'max:255'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'full_name.required'    => 'الاسم الرباعي مطلوب.',
            'phone.required'        => 'رقم الهاتف مطلوب.',
            'phone.regex'           => 'رقم الهاتف يجب أن يبدأ بـ 09 أو +218 ويكون 10 أرقام.',
            'phone.unique'          => 'رقم الهاتف مسجل بالفعل.',
            'email.unique'          => 'البريد الإلكتروني مسجل بالفعل.',
            'gender.required'       => 'الجنس مطلوب.',
            'dob.required'          => 'تاريخ الميلاد مطلوب.',
            'dob.before'            => 'تاريخ الميلاد يجب أن يكون في الماضي.',
            'address.required'      => 'العنوان مطلوب.',
            'password.required'     => 'كلمة المرور مطلوبة.',
            'password.min'          => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.confirmed'    => 'كلمة المرور وتأكيدها غير متطابقتان.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $student = Student::create([
            'student_number'    => 'STU-' . strtoupper(uniqid()),
            'full_name'         => $request->full_name,
            'phone'             => $request->phone,
            'email'             => $request->email,
            'gender'            => $request->gender,
            'dob'               => $request->dob,
            'address'           => $request->address,
            'registration_date' => now()->format('Y-m-d'),
            'identity_status'   => 'Pending',
            'password'          => $request->password,
        ]);

        Auth::guard('web')->login($student);

        return redirect('/')->with('success', 'مرحباً بك ' . $student->full_name . '! تم إنشاء حسابك بنجاح.');
    }
}
