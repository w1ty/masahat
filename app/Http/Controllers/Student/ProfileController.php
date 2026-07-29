<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $student = Auth::guard('web')->user();
        return view('student.profile.edit', compact('student'));
    }

    public function update(Request $request)
    {
        $student = Auth::guard('web')->user();

        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'address'   => ['required', 'string', 'max:255'],
            'avatar'    => ['nullable', 'image', 'max:2048'], // 2MB max image
        ], [
            'full_name.required' => 'الاسم الرباعي مطلوب.',
            'address.required'   => 'العنوان مطلوب.',
            'avatar.image'       => 'الملف يجب أن يكون صورة (JPG, PNG, GIF).',
            'avatar.max'         => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.',
        ]);

        $data = [
            'full_name' => $request->full_name,
            'address'   => $request->address,
        ];

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($student->avatar) {
                Storage::disk('public')->delete($student->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $student->update($data);

        return back()->with('success', 'تم تحديث الملف الشخصي والصورة بنجاح.');
    }
}
