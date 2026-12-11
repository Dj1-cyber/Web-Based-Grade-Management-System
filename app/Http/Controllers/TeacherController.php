<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    /**
     * Display all teachers
     */
    public function index(Request $request)
    {
        $query = Teacher::query();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('teacher_id', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");

            });
        }

        $teachers = $query
            ->orderBy('teacher_id')
            ->paginate(10)
            ->withQueryString();

        return view('teachers.index', compact('teachers'));
    }

/**
 * Display all course offerings assigned to a teacher
 */
public function courses(Teacher $teacher)
{
    $offerings = $teacher->courseOfferings()
        ->with([
            'course',
            'section.department',
            'section.program',
        ])
        ->orderByDesc('academic_year')
        ->orderBy('semester')
        ->get();

    return view(
        'teachers.courses',
        compact('teacher', 'offerings')
    );
}

    /**
     * Show create form
     */
    public function create()
    {
        return view('teachers.create');
    }


    /**
     * Generate a unique Teacher ID
     *
     * Example:
     * RVU-TCH-7K4P92
     * RVU-TCH-M8Q31X
     */
    private function generateTeacherId(): string
    {
        do {

            $characters =
                'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

            $randomPart = '';

            for ($i = 0; $i < 6; $i++) {

                $randomPart .= $characters[
                    random_int(
                        0,
                        strlen($characters) - 1
                    )
                ];

            }

            $teacherId =
                'RVU-TCH-' . $randomPart;

        } while (
            Teacher::where(
                'teacher_id',
                $teacherId
            )->exists()
        );

        return $teacherId;
    }


    /**
     * Generate a unique default email
     *
     * Example:
     * teacher001@rvu.edu
     */
    private function generateTeacherEmail(): string
    {
        $number = 1;

        do {

            $email =
                'teacher' . str_pad(
                    $number,
                    3,
                    '0',
                    STR_PAD_LEFT
                ) . '@rvu.edu';

            $number++;

        } while (
            User::where('email', $email)->exists()
        );

        return $email;
    }

    /**

* Generate a secure temporary password
*
* Example:
* Rvu@7Kp92Xm
  */
  private function generateTemporaryPassword(): string
  {
  $characters =
  'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';

  do {

  
   $password = '';

   for ($i = 0; $i < 10; $i++) {

       $password .= $characters[
           random_int(
               0,
               strlen($characters) - 1
           )
       ];

   }

   /*
   |--------------------------------------------------------------------------
   | Make sure password contains required character types
   |--------------------------------------------------------------------------
   */

   $password .= '@';

   $password .= random_int(10, 99);

  } while (
  strlen($password) < 8
  );

  return $password;
  }



    /**
     * Store new teacher
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email',
                'unique:teachers,email',
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Generate Teacher ID
        |--------------------------------------------------------------------------
        */

        $teacherId =
            $this->generateTeacherId();


        /*
        |--------------------------------------------------------------------------
        | Generate Email If Not Provided
        |--------------------------------------------------------------------------
        */

        $email =
            !empty($validated['email'])
                ? strtolower(trim($validated['email']))
                : $this->generateTeacherEmail();


        /*
        |--------------------------------------------------------------------------
        | Clean Name & Phone
        |--------------------------------------------------------------------------
        */

        $name =
            trim($validated['name']);

        $phone =
            trim($validated['phone']);


        /*
        |--------------------------------------------------------------------------
        | Default Login Password
        |--------------------------------------------------------------------------
        */

        $temporaryPassword = $this->generateTemporaryPassword();


        /*
        |--------------------------------------------------------------------------
        | Create User + Teacher
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $teacherId,
            $name,
            $email,
            $phone,
            $temporaryPassword
        ) {

            /*
            |--------------------------------------------------------------------------
            | Create Login Account
            |--------------------------------------------------------------------------
            */

            $user = User::create([

                'name' =>
                    $name,

                'email' =>
                    $email,

                'password' =>
                    Hash::make($temporaryPassword),

                'role' =>
                    'teacher',

            ]);


            /*
            |--------------------------------------------------------------------------
            | Force First Login Password Change
            |--------------------------------------------------------------------------
            */

            $user->must_change_password = true;

            $user->save();


            /*
            |--------------------------------------------------------------------------
            | Create Teacher
            |--------------------------------------------------------------------------
            */

            Teacher::create([

                'user_id' =>
                    $user->id,

                'teacher_id' =>
                    $teacherId,

                'name' =>
                    $name,

                'email' =>
                    $email,

                'phone' =>
                    $phone,

            ]);

        });


        return redirect()
            ->route('teachers.index')
            ->with(
                'success',
                "Teacher created successfully. Teacher ID: {$teacherId}. Login password: {$temporaryPassword}"
            );
    }


    /**
     * Show edit form
     */
    public function edit(Teacher $teacher)
    {
        return view(
            'teachers.edit',
            compact('teacher')
        );
    }


    /**
     * Update teacher
     */
    public function update(
        Request $request,
        Teacher $teacher
    ) {

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email,' .
                $teacher->user_id,

                'unique:teachers,email,' .
                $teacher->id,
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Generate Email If Empty
        |--------------------------------------------------------------------------
        */

        $email =
            !empty($validated['email'])
                ? strtolower(trim($validated['email']))
                : $teacher->email;


        $name =
            trim($validated['name']);

        $phone =
            trim($validated['phone']);


        /*
        |--------------------------------------------------------------------------
        | Update User + Teacher
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $teacher,
            $name,
            $email,
            $phone
        ) {

            /*
            |--------------------------------------------------------------------------
            | Update User Account
            |--------------------------------------------------------------------------
            */

            if ($teacher->user) {

                $teacher->user->update([

                    'name' =>
                        $name,

                    'email' =>
                        $email,

                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | Update Teacher
            |--------------------------------------------------------------------------
            |
            | Teacher ID is intentionally NOT updated.
            |
            */

            $teacher->update([

                'name' =>
                    $name,

                'email' =>
                    $email,

                'phone' =>
                    $phone,

            ]);

        });


        return redirect()
            ->route('teachers.index')
            ->with(
                'success',
                'Teacher updated successfully.'
            );
    }


    /**
     * Reset teacher password
     *
     * This creates a new temporary password.
     * The teacher must change it after login.
     */
    public function resetPassword(Teacher $teacher)
    {
        /*
        |--------------------------------------------------------------------------
        | Make sure Teacher has a User account
        |--------------------------------------------------------------------------
        */

        if (!$teacher->user) {

            return redirect()
                ->route('teachers.index')
                ->with(
                    'error',
                    'This teacher does not have a login account.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Generate New Temporary Password
        |--------------------------------------------------------------------------
        */

        $temporaryPassword =
            $this->generateTemporaryPassword();


        /*
        |--------------------------------------------------------------------------
        | Reset Password
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $teacher,
            $temporaryPassword
        ) {

            $user = $teacher->user;

            $user->password =
                Hash::make($temporaryPassword);

            /*
            |--------------------------------------------------------------------------
            | Force Teacher To Change Password
            |--------------------------------------------------------------------------
            */

            $user->must_change_password = true;

            $user->save();

        });


        /*
        |--------------------------------------------------------------------------
        | Show Temporary Credentials
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('teachers.index')
            ->with(
                'reset_credentials',
                [
                    'teacher_id' =>
                        $teacher->teacher_id,

                    'name' =>
                        $teacher->name,

                    'email' =>
                        $teacher->email,

                    'password' =>
                        $temporaryPassword,
                ]
            );
    }


    /**
     * Delete teacher
     */
    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {

            /*
            |--------------------------------------------------------------------------
            | Remove Course Assignments
            |--------------------------------------------------------------------------
            */

            $teacher->courses()->detach();


            /*
            |--------------------------------------------------------------------------
            | Remove User Account
            |--------------------------------------------------------------------------
            */

            if ($teacher->user) {

                $teacher->user->delete();

            }


            /*
            |----------------------------------------------------------------------
            | Remove Teacher
            |--------------------------------------------------------------------------
            */

            $teacher->delete();

        });


        return redirect()
            ->route('teachers.index')
            ->with(
                'success',
                'Teacher and login account deleted successfully.'
            );
    }
}