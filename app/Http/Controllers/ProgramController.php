<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    /**
     * Display programs belonging to a department.
     */
    public function index(Department $department)
    {
        $programs = $department->programs()
            ->orderBy('name')
            ->paginate(10);

        return view(
            'programs.index',
            compact('department', 'programs')
        );
    }


    /**
     * Return active programs as JSON.
     *
     * Used by Student Add/Edit:
     * Department -> Academic Program
     */
    public function data(Department $department)
    {
        $programs = $department->programs()
            ->where('status', 'Active')
            ->orderBy('name')
            ->get([
                'id',
                'department_id',
                'name',
                'code',
                'program_level',
                'study_mode',
                'duration_years',
                'total_semesters',
                'status',
            ]);

        return response()->json($programs);
    }


    /**
     * Show create form for a program under a department.
     */
    public function create(Department $department)
    {
        $programLevels = [
            'Diploma',
            'Degree',
            'Masters',
            'PhD',
        ];

        $studyModes = [
            'Regular',
            'Weekend',
            'Distance',
        ];

        return view(
            'programs.create',
            compact(
                'department',
                'programLevels',
                'studyModes'
            )
        );
    }


    /**
     * Store a new program under a department.
     */
    public function store(
        Request $request,
        Department $department
    ) {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'unique:programs,code',
            ],

            'program_level' => [
                'required',
                'in:Diploma,Degree,Masters,PhD',
            ],

            'study_mode' => [
                'required',
                'in:Regular,Weekend,Distance',
            ],

            'duration_years' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],

            'total_semesters' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],

            'status' => [
                'required',
                'in:Active,Inactive',
            ],
        ]);


        $validated['department_id'] = $department->id;

        $validated['name'] = trim($validated['name']);

        $validated['code'] = strtoupper(
            trim($validated['code'])
        );


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Program Definition
        |--------------------------------------------------------------------------
        */

        $exists = Program::where(
                'department_id',
                $department->id
            )
            ->where(
                'name',
                $validated['name']
            )
            ->where(
                'program_level',
                $validated['program_level']
            )
            ->where(
                'study_mode',
                $validated['study_mode']
            )
            ->exists();


        if ($exists) {

            return back()
                ->withInput()
                ->withErrors([
                    'name' =>
                        'This program already exists for the selected department, level and study mode.',
                ]);
        }


        Program::create($validated);


        return redirect()
            ->route(
                'departments.programs',
                $department
            )
            ->with(
                'success',
                'Program created successfully.'
            );
    }


    /**
     * Show edit form.
     */
    public function edit(
        Department $department,
        Program $program
    ) {
        abort_unless(
            $program->department_id === $department->id,
            404
        );


        $programLevels = [
            'Diploma',
            'Degree',
            'Masters',
            'PhD',
        ];

        $studyModes = [
            'Regular',
            'Weekend',
            'Distance',
        ];


        return view(
            'programs.edit',
            compact(
                'department',
                'program',
                'programLevels',
                'studyModes'
            )
        );
    }


    /**
     * Update program.
     */
    public function update(
        Request $request,
        Department $department,
        Program $program
    ) {
        abort_unless(
            $program->department_id === $department->id,
            404
        );


        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique(
                    'programs',
                    'code'
                )->ignore($program->id),
            ],

            'program_level' => [
                'required',
                'in:Diploma,Degree,Masters,PhD',
            ],

            'study_mode' => [
                'required',
                'in:Regular,Weekend,Distance',
            ],

            'duration_years' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],

            'total_semesters' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],

            'status' => [
                'required',
                'in:Active,Inactive',
            ],
        ]);


        $validated['name'] = trim($validated['name']);

        $validated['code'] = strtoupper(
            trim($validated['code'])
        );


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Program Definition
        |--------------------------------------------------------------------------
        */

        $exists = Program::where(
                'department_id',
                $department->id
            )
            ->where(
                'name',
                $validated['name']
            )
            ->where(
                'program_level',
                $validated['program_level']
            )
            ->where(
                'study_mode',
                $validated['study_mode']
            )
            ->where(
                'id',
                '!=',
                $program->id
            )
            ->exists();


        if ($exists) {

            return back()
                ->withInput()
                ->withErrors([
                    'name' =>
                        'This program already exists for the selected department, level and study mode.',
                ]);
        }


        $program->update($validated);


        return redirect()
            ->route(
                'departments.programs',
                $department
            )
            ->with(
                'success',
                'Program updated successfully.'
            );
    }


    /**
     * Delete program.
     */
    public function destroy(
        Department $department,
        Program $program
    ) {
        abort_unless(
            $program->department_id === $department->id,
            404
        );


        if ($program->students()->exists()) {

            return redirect()
                ->route(
                    'departments.programs',
                    $department
                )
                ->with(
                    'error',
                    'This program cannot be deleted because students are currently assigned to it.'
                );
        }


        $program->delete();


        return redirect()
            ->route(
                'departments.programs',
                $department
            )
            ->with(
                'success',
                'Program deleted successfully.'
            );
    }
}