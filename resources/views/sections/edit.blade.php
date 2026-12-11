@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- ============================================================
        HEADER
    ============================================================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold text-primary mb-1">
                Edit Section
            </h2>

            <p class="text-muted mb-0">
                Update section information.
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
        EDIT SECTION FORM
    ============================================================= --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white py-3">

            <strong>
                Section Information
            </strong>

        </div>


        <div class="card-body">

            <form action="{{ route('sections.update', $section->id) }}"
                  method="POST">

                @csrf
                @method('PUT')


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
                                    {{ old('department_id', $section->department_id) == $department->id ? 'selected' : '' }}>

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
                                required>

                            <option value="">
                                -- Loading Programs --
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
                               value="{{ old('academic_year', $section->academic_year) }}"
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
                                {{ old('semester', $section->semester) == 'Semester I' ? 'selected' : '' }}>

                                Semester I

                            </option>

                            <option value="Semester II"
                                {{ old('semester', $section->semester) == 'Semester II' ? 'selected' : '' }}>

                                Semester II

                            </option>

                            <option value="Semester III (Summer)"
                                {{ old('semester', $section->semester) == 'Semester III (Summer)' ? 'selected' : '' }}>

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
                               value="{{ old('name', $section->name) }}"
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
                ============================================================= --}}
                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-primary">

                        Update Section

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


    /*
    |--------------------------------------------------------------------------
    | Existing Program
    |--------------------------------------------------------------------------
    */

    const existingProgram =
        "{{ old('program_id', $section->program_id) }}";


    /*
    |--------------------------------------------------------------------------
    | Load Programs
    |--------------------------------------------------------------------------
    */

    function loadPrograms(departmentId, selectedProgramId = null)
    {

        programSelect.innerHTML =
            '<option value="">-- Loading Programs --</option>';

        programSelect.disabled = true;


        if (!departmentId) {

            programSelect.innerHTML =
                '<option value="">-- Select Department First --</option>';

            return;
        }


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


                if (
                    selectedProgramId &&
                    String(selectedProgramId) === String(program.id)
                ) {

                    option.selected = true;

                }


                programSelect.appendChild(option);

            });


            programSelect.disabled = false;

        })

        .catch(error => {

            console.error(error);

            programSelect.innerHTML =
                '<option value="">Unable to Load Programs</option>';

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Department Change
    |--------------------------------------------------------------------------
    */

    departmentSelect.addEventListener('change', function () {

        loadPrograms(this.value);

    });


    /*
    |--------------------------------------------------------------------------
    | Load Existing Programs When Page Opens
    |--------------------------------------------------------------------------
    */

    if (departmentSelect.value) {

        loadPrograms(
            departmentSelect.value,
            existingProgram
        );

    }

});

</script>

@endsection