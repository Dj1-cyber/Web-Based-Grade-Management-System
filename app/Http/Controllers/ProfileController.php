<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display logged in user's profile.
     */
    public function index()
    {
        $user = Auth::user();

        $student = null;
        $teacher = null;
        $currentGPA = null;
        $cgpa = null;

        if ($user->isStudent() && $user->student) {

            $student = $user->student;

            // Current GPA
            $current = Grade::where('student_id', $student->id)
                ->latest('id')
                ->first();

            if ($current) {
                $currentGPA = $student->calculateGPA(
                    $current->academic_year,
                    $current->semester
                );
            }

            // Overall CGPA
            $cgpa = $student->calculateGPA();
        }

        if ($user->isTeacher()) {
            $teacher = $user->teacher;
        }

        return view('profile.index', compact(
            'user',
            'student',
            'teacher',
            'currentGPA',
            'cgpa'
        ));
    }


    /**
     * Edit profile.
     */
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }


    /**
     * Update profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('profile_photo')) {

            if (
                $user->profile_photo &&
                Storage::disk('public')->exists($user->profile_photo)
            ) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $path = $request->file('profile_photo')
                ->store('profile_photos', 'public');

            $user->profile_photo = $path;
        }

        $user->save();

        return redirect()
            ->route('profile.index')
            ->with(
                'success',
                'Profile updated successfully.'
            );
    }


    /**
     * Show change password page.
     */
    public function changePasswordForm()
    {
        return view('profile.change-password');
    }


    /**
     * Update password.
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Check Current Password
        |--------------------------------------------------------------------------
        */

        if (! Hash::check($request->current_password, $user->password)) {

            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Update Password
        |--------------------------------------------------------------------------
        */

        $user->password = Hash::make($request->password);


        /*
        |--------------------------------------------------------------------------
        | Password has been changed
        |--------------------------------------------------------------------------
        |
        | If the user was using the default password, they no longer
        | need to be forced to change it.
        |
        */

        $user->must_change_password = false;

        $user->save();


        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('profile.index')
            ->with(
                'success',
                'Password changed successfully.'
            );
    }
}