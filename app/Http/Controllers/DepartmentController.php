<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index()
    {
        $departments = Department::with([
                'programs' => function ($query) {
                    $query->orderBy('name');
                }
            ])
            ->withCount('students')
            ->orderBy('name')
            ->paginate(10);

        return view(
            'departments.index',
            compact('departments')
        );
    }


    /**
     * Display the specified department and its programs.
     */
    public function show(Department $department)
    {
        $department->load([
            'programs' => function ($query) {
                $query->orderBy('name');
            }
        ]);

        return view(
            'departments.show',
            compact('department')
        );
    }


    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        return view('departments.create');
    }


    /**
     * Store a newly created department with its programs.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Department
            |--------------------------------------------------------------------------
            */

            'name' => [
                'required',
                'string',
                'max:255',
                'unique:departments,name',
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                'unique:departments,code',
            ],


            /*
            |--------------------------------------------------------------------------
            | Programs
            |--------------------------------------------------------------------------
            */

            'programs' => [
                'nullable',
                'array',
            ],

            'programs.*.name' => [
                'required',
                'string',
                'max:255',
            ],

            'programs.*.code' => [
                'required',
                'string',
                'max:50',
            ],

            'programs.*.program_level' => [
                'required',
                'in:Diploma,Degree,Masters,PhD',
            ],

            'programs.*.study_mode' => [
                'required',
                'in:Regular,Weekend,Distance',
            ],

            'programs.*.duration_years' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],

            'programs.*.total_semesters' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],

            'programs.*.status' => [
                'required',
                'in:Active,Inactive',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Clean Department Data
        |--------------------------------------------------------------------------
        */

        $departmentName = trim(
            $validated['name']
        );

        $departmentCode = strtoupper(
            trim($validated['code'])
        );


        /*
        |--------------------------------------------------------------------------
        | Clean Programs
        |--------------------------------------------------------------------------
        */

        $programs = $validated['programs'] ?? [];


        foreach ($programs as $index => $program) {

            $programs[$index]['name'] =
                trim($program['name']);

            $programs[$index]['code'] =
                strtoupper(trim($program['code']));

        }


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Program Codes
        |--------------------------------------------------------------------------
        |
        | Program code is globally unique because the programs migration
        | defines the code column as unique.
        |
        */

        $programCodes = collect($programs)
            ->pluck('code');

        if ($programCodes->duplicates()->isNotEmpty()) {

            return back()
                ->withInput()
                ->withErrors([
                    'programs' =>
                        'Each program must have a unique program code.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Program Definition
        |--------------------------------------------------------------------------
        */

        $programDefinitions = collect($programs)
            ->map(function ($program) {

                return strtolower(
                    $program['name']
                    . '|'
                    . $program['program_level']
                    . '|'
                    . $program['study_mode']
                );

            });


        if ($programDefinitions->duplicates()->isNotEmpty()) {

            return back()
                ->withInput()
                ->withErrors([
                    'programs' =>
                        'The same program definition cannot be added more than once.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Create Department + Programs in One Transaction
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $departmentName,
            $departmentCode,
            $programs
        ) {

            $department = Department::create([
                'name' => $departmentName,
                'code' => $departmentCode,
            ]);


            foreach ($programs as $program) {

                Program::create([

                    'department_id' =>
                        $department->id,

                    'name' =>
                        $program['name'],

                    'code' =>
                        $program['code'],

                    'program_level' =>
                        $program['program_level'],

                    'study_mode' =>
                        $program['study_mode'],

                    'duration_years' =>
                        $program['duration_years'],

                    'total_semesters' =>
                        $program['total_semesters'],

                    'status' =>
                        $program['status'],

                ]);

            }

        });


        return redirect()
            ->route('departments.index')
            ->with(
                'success',
                'Department and its programs created successfully.'
            );
    }


    /**
     * Show the form for editing the specified department.
     */
    public function edit(Department $department)
    {
        $department->load([
            'programs' => function ($query) {
                $query->orderBy('name');
            }
        ]);

        return view(
            'departments.edit',
            compact('department')
        );
    }


    /**
     * Update department and its programs.
     */
    public function update(
        Request $request,
        Department $department
    ) {

        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Department
            |--------------------------------------------------------------------------
            */

            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique(
                    'departments',
                    'name'
                )->ignore($department->id),
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique(
                    'departments',
                    'code'
                )->ignore($department->id),
            ],


            /*
            |--------------------------------------------------------------------------
            | Programs
            |--------------------------------------------------------------------------
            */

            'programs' => [
                'nullable',
                'array',
            ],

            'programs.*.id' => [
                'nullable',
                'integer',
                'exists:programs,id',
            ],

            'programs.*.name' => [
                'required',
                'string',
                'max:255',
            ],

            'programs.*.code' => [
                'required',
                'string',
                'max:50',
            ],

            'programs.*.program_level' => [
                'required',
                'in:Diploma,Degree,Masters,PhD',
            ],

            'programs.*.study_mode' => [
                'required',
                'in:Regular,Weekend,Distance',
            ],

            'programs.*.duration_years' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],

            'programs.*.total_semesters' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],

            'programs.*.status' => [
                'required',
                'in:Active,Inactive',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Clean Department Data
        |--------------------------------------------------------------------------
        */

        $departmentName = trim(
            $validated['name']
        );

        $departmentCode = strtoupper(
            trim($validated['code'])
        );


        $programs = $validated['programs'] ?? [];


        /*
        |--------------------------------------------------------------------------
        | Clean Program Data
        |--------------------------------------------------------------------------
        */

        foreach ($programs as $index => $program) {

            $programs[$index]['name'] =
                trim($program['name']);

            $programs[$index]['code'] =
                strtoupper(trim($program['code']));

        }


        /*
        |--------------------------------------------------------------------------
        | Validate Program Ownership
        |--------------------------------------------------------------------------
        |
        | A program submitted while editing this department must actually
        | belong to this department.
        |
        */

        foreach ($programs as $program) {

            if (!empty($program['id'])) {

                $belongsToDepartment =
                    $department->programs()
                        ->where(
                            'id',
                            $program['id']
                        )
                        ->exists();


                if (!$belongsToDepartment) {

                    return back()
                        ->withInput()
                        ->withErrors([
                            'programs' =>
                                'Invalid program assignment detected.',
                        ]);
                }

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Program Codes
        |--------------------------------------------------------------------------
        */

        $programCodes = collect($programs)
            ->pluck('code');


        if ($programCodes->duplicates()->isNotEmpty()) {

            return back()
                ->withInput()
                ->withErrors([
                    'programs' =>
                        'Each program must have a unique program code.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Program Definition
        |--------------------------------------------------------------------------
        */

        $programDefinitions = collect($programs)
            ->map(function ($program) {

                return strtolower(
                    $program['name']
                    . '|'
                    . $program['program_level']
                    . '|'
                    . $program['study_mode']
                );

            });


        if ($programDefinitions->duplicates()->isNotEmpty()) {

            return back()
                ->withInput()
                ->withErrors([
                    'programs' =>
                        'The same program definition cannot be added more than once.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Update Department + Programs
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $department,
            $departmentName,
            $departmentCode,
            $programs
        ) {

            /*
            |--------------------------------------------------------------------------
            | Update Department
            |--------------------------------------------------------------------------
            */

            $department->update([

                'name' =>
                    $departmentName,

                'code' =>
                    $departmentCode,

            ]);


            /*
            |--------------------------------------------------------------------------
            | Existing Program IDs
            |--------------------------------------------------------------------------
            */

            $submittedProgramIds = collect($programs)
                ->pluck('id')
                ->filter()
                ->values()
                ->all();


            /*
            |--------------------------------------------------------------------------
            | Delete Removed Programs
            |--------------------------------------------------------------------------
            */

            $department
                ->programs()
                ->whereNotIn(
                    'id',
                    $submittedProgramIds
                )
                ->delete();


            /*
            |--------------------------------------------------------------------------
            | Create / Update Programs
            |--------------------------------------------------------------------------
            */

            foreach ($programs as $programData) {

                if (!empty($programData['id'])) {

                    $program = $department
                        ->programs()
                        ->where(
                            'id',
                            $programData['id']
                        )
                        ->firstOrFail();


                    $program->update([

                        'name' =>
                            $programData['name'],

                        'code' =>
                            $programData['code'],

                        'program_level' =>
                            $programData['program_level'],

                        'study_mode' =>
                            $programData['study_mode'],

                        'duration_years' =>
                            $programData['duration_years'],

                        'total_semesters' =>
                            $programData['total_semesters'],

                        'status' =>
                            $programData['status'],

                    ]);

                } else {

                    $department->programs()->create([

                        'name' =>
                            $programData['name'],

                        'code' =>
                            $programData['code'],

                        'program_level' =>
                            $programData['program_level'],

                        'study_mode' =>
                            $programData['study_mode'],

                        'duration_years' =>
                            $programData['duration_years'],

                        'total_semesters' =>
                            $programData['total_semesters'],

                        'status' =>
                            $programData['status'],

                    ]);

                }

            }

        });


        return redirect()
            ->route('departments.index')
            ->with(
                'success',
                'Department and its programs updated successfully.'
            );
    }


    /**
     * Remove the specified department.
     */
    public function destroy(Department $department)
    {
        /*
        |--------------------------------------------------------------------------
        | Do not delete department if students are assigned.
        |--------------------------------------------------------------------------
        */

        if ($department->students()->exists()) {

            return redirect()
                ->route('departments.index')
                ->with(
                    'error',
                    'This department cannot be deleted because students are currently assigned to it.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Delete Department
        |--------------------------------------------------------------------------
        |
        | Programs are protected by restrictOnDelete in the migration.
        | Therefore, remove its programs first.
        |
        */

        DB::transaction(function () use ($department) {

            $department->programs()->delete();

            $department->delete();

        });


        return redirect()
            ->route('departments.index')
            ->with(
                'success',
                'Department and its programs deleted successfully.'
            );
    }
}