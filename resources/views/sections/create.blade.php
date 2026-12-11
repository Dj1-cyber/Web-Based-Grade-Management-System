@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- ============================================================
        HEADER
    ============================================================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold text-primary mb-1">
                Add Section
            </h2>

            <p class="text-muted mb-0">
                Create an academic section by department, program,
                academic year, and semester.
            </p>
        </div>

        <div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary me-2">
                Dashboard
            </a>

            <a href="{{ route('sections.index') }}"
               class="btn btn-outline-primary">
                Back to Sections
            </a>

        </div>

    </div>


    {{-- ============================================================
        VALIDATION ERRORS
    ============================================================= --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Please check the following:</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- ============================================================
        CREATE SECTION FORM
    ============================================================= --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white py-3">

            <strong>
                Section Information
            </strong>

        </div>


        <div class="card-body">

            <form action="{{ route('sections.store') }}"
                  method="POST">

                @csrf


                <div class="row g-3">


                    {{-- ====================================================
                        DEPARTMENT
                    ===================================================== --}}
                    <div class="col-md-6">

                        <label for="department_id"
                               class="form-label fw-semibold">

                            Department

                        </label>

                        <select name="department_id"
                                id="department_id"
                                class="form-select"
                                required>

                            <option value="">
                                -- Select Department --
                            </option>

                            @foreach($departments as $department)

                                <option value="{{ $department->id }}"
                                    {{ old('department_id') == $department->id ? 'selected' : '' }}>

                                    {{ $department->name }}
                                    ({{ $department->code }})

                                </option>

                            @endforeach

                        </select>

                        @error('department_id')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ====================================================
                        PROGRAM
                    ===================================================== --}}
                    <div class="col-md-6">

                        <label for="program_id"
                               class="form-label fw-semibold">

                            Academic Program

                        </label>

                        <select name="program_id"
                                id="program_id"
                                class="form-select"
                                required
                                disabled>

                            <option value="">
                                -- Select Department First --
                            </option>

                        </select>

                        @error('program_id')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ====================================================
                        ACADEMIC YEAR
                    ===================================================== --}}
                    <div class="col-md-6">

                        <label for="academic_year"
                               class="form-label fw-semibold">

                            Academic Year

                        </label>

                        <input type="text"
                               name="academic_year"
                               id="academic_year"
                               class="form-control"
                               value="{{ old('academic_year') }}"
                               placeholder="Example: 2026/2027"
                               maxlength="20"
                               required>

                        @error('academic_year')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ====================================================
                        SEMESTER
                    ===================================================== --}}
                    <div class="col-md-6">

                        <label for="semester"
                               class="form-label fw-semibold">

                            Semester

                        </label>

                        <select name="semester"
                                id="semester"
                                class="form-select"
                                required>

                            <option value="">
                                -- Select Semester --
                            </option>

                            <option value="Semester I"
                                {{ old('semester') == 'Semester I' ? 'selected' : '' }}>

                                Semester I

                            </option>

                            <option value="Semester II"
                                {{ old('semester') == 'Semester II' ? 'selected' : '' }}>

                                Semester II

                            </option>

                            <option value="Semester III (Summer)"
                                {{ old('semester') == 'Semester III (Summer)' ? 'selected' : '' }}>

                                Semester III (Summer)

                            </option>

                        </select>

                        @error('semester')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ====================================================
                        SECTION NAME
                    ===================================================== --}}
                    <div class="col-md-6">

                        <label for="name"
                               class="form-label fw-semibold">

                            Section Name

                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Example: A"
                               maxlength="50"
                               required>

                        <div class="form-text">
                            Example: A, B, C or Section A.
                        </div>

                        @error('name')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>


                {{-- ====================================================
                    ACTION BUTTONS
                ===================================================== --}}
                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-primary">

                        Save Section

                    </button>

                    <a href="{{ route('sections.index') }}"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- ================================================================
    DEPARTMENT → PROGRAM DYNAMIC DROPDOWN
================================================================= --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const departmentSelect =
        document.getElementById('department_id');

    const programSelect =
        document.getElementById('program_id');


    departmentSelect.addEventListener('change', function () {

        const departmentId = this.value;


        /*
        |--------------------------------------------------------------------------
        | Reset Program
        |--------------------------------------------------------------------------
        */

        programSelect.innerHTML =
            '<option value="">-- Loading Programs --</option>';

        programSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | No Department Selected
        |--------------------------------------------------------------------------
        */

        if (!departmentId) {

            programSelect.innerHTML =
                '<option value="">-- Select Department First --</option>';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Fetch Programs
        |--------------------------------------------------------------------------
        */

        fetch(
            `/departments/${departmentId}/programs/data`
        )

        .then(response => {

            if (!response.ok) {
                throw new Error('Failed to load programs.');
            }

            return response.json();

        })

        .then(programs => {

            programSelect.innerHTML =
                '<option value="">-- Select Program --</option>';


            if (programs.length === 0) {

                programSelect.innerHTML =
                    '<option value="">No Programs Found</option>';

                return;
            }


            programs.forEach(program => {

                const option =
                    document.createElement('option');

                option.value = program.id;

                option.textContent =
                    `${program.name} (${program.code})`;

                programSelect.appendChild(option);

            });


            programSelect.disabled = false;

        })

        .catch(error => {

            console.error(error);

            programSelect.innerHTML =
                '<option value="">Unable to Load Programs</option>';

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Restore Old Department / Program After Validation Error
    |--------------------------------------------------------------------------
    */

    const oldDepartment =
        "{{ old('department_id') }}";

    const oldProgram =
        "{{ old('program_id') }}";


    if (oldDepartment) {

        departmentSelect.value = oldDepartment;

        departmentSelect.dispatchEvent(
            new Event('change')
        );


        /*
        | Wait until programs are loaded
        */

        const checkProgram = setInterval(function () {

            if (!programSelect.disabled) {

                programSelect.value = oldProgram;

                clearInterval(checkProgram);

            }

        }, 100);

    }

});

</script>

@endsection