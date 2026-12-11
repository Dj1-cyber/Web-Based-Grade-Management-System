<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Department;
use App\Models\Program;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    /**
     * Display a listing of sections.
     */
    public function index()
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        $sections = Section::with([
            'department',
            'program',
        ])
        ->orderBy('academic_year', 'desc')
        ->orderBy('semester')
        ->orderBy('name')
        ->get();

        return view(
            'sections.index',
            compact('sections')
        );
    }

    /**
     * Show the form for creating a new section.
     */
public function create()
{
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Only Admin & Registrar
    |--------------------------------------------------------------------------
    */

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    /*
    |--------------------------------------------------------------------------
    | Departments
    |--------------------------------------------------------------------------
    */

    $departments = \App\Models\Department::orderBy('name')
        ->get();

    return view(
        'sections.create',
        compact('departments')
    );
}

    /**
     * Store a newly created section.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'department_id' => [
                'required',
                'exists:departments,id',
            ],

            'program_id' => [
                'required',
                'exists:programs,id',
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'academic_year' => [
                'required',
                'string',
                'max:20',
            ],

            'semester' => [
                'required',
                'string',
                'max:30',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Make sure selected program belongs to selected department
        |--------------------------------------------------------------------------
        */

        $program = Program::where('id', $validated['program_id'])
            ->where('department_id', $validated['department_id'])
            ->first();

        if (! $program) {
            return back()
                ->withInput()
                ->withErrors([
                    'program_id' => 'The selected program does not belong to the selected department.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent duplicate section
        |--------------------------------------------------------------------------
        */

        $exists = Section::where('program_id', $validated['program_id'])
            ->where('name', $validated['name'])
            ->where('academic_year', $validated['academic_year'])
            ->where('semester', $validated['semester'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'This section already exists for the selected program, academic year and semester.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Create Section
        |--------------------------------------------------------------------------
        */

        Section::create($validated);

        return redirect()
            ->route('sections.index')
            ->with(
                'success',
                'Section created successfully.'
            );
    }

    /**
     * Display the specified section.
     */
    public function show(Section $section)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        $section->load([
            'department',
            'program',
        ]);

        return view(
            'sections.show',
            compact('section')
        );
    }

    /**
     * Show the form for editing the specified section.
     */
    public function edit(Section $section)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        $departments = Department::orderBy('name')->get();

        $programs = Program::where(
            'department_id',
            $section->department_id
        )
        ->orderBy('name')
        ->get();

        return view(
            'sections.edit',
            compact(
                'section',
                'departments',
                'programs'
            )
        );
    }

    /**
     * Update the specified section.
     */
    public function update(
        Request $request,
        Section $section
    ) {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'department_id' => [
                'required',
                'exists:departments,id',
            ],

            'program_id' => [
                'required',
                'exists:programs,id',
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'academic_year' => [
                'required',
                'string',
                'max:20',
            ],

            'semester' => [
                'required',
                'string',
                'max:30',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Make sure selected program belongs to department
        |--------------------------------------------------------------------------
        */

        $program = Program::where('id', $validated['program_id'])
            ->where('department_id', $validated['department_id'])
            ->first();

        if (! $program) {
            return back()
                ->withInput()
                ->withErrors([
                    'program_id' => 'The selected program does not belong to the selected department.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent duplicate section
        |--------------------------------------------------------------------------
        */

        $exists = Section::where('program_id', $validated['program_id'])
            ->where('name', $validated['name'])
            ->where('academic_year', $validated['academic_year'])
            ->where('semester', $validated['semester'])
            ->where('id', '!=', $section->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'This section already exists for the selected program, academic year and semester.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Update Section
        |--------------------------------------------------------------------------
        */

        $section->update($validated);

        return redirect()
            ->route('sections.index')
            ->with(
                'success',
                'Section updated successfully.'
            );
    }

    /**
     * Remove the specified section.
     */
    public function destroy(Section $section)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        $section->delete();

        return redirect()
            ->route('sections.index')
            ->with(
                'success',
                'Section deleted successfully.'
            );
    }
}