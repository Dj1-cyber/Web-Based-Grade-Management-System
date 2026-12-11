@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="mb-4">

        <a href="{{ route('departments.index') }}"
           class="text-decoration-none">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Departments

        </a>

        <h2 class="fw-bold mt-3 mb-1">
            Add Department
        </h2>

        <p class="text-muted mb-0">
            Create a department and add its academic programs
        </p>

    </div>


    {{-- VALIDATION ERRORS --}}
    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            <div class="fw-semibold mb-2">

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                Please correct the following errors:

            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- MAIN FORM --}}
    <form action="{{ route('departments.store') }}"
          method="POST"
          id="departmentForm">

        @csrf


        {{-- =====================================================
             DEPARTMENT INFORMATION
        ====================================================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 py-3">

                <h5 class="fw-bold mb-1">

                    <i class="bi bi-building me-2"></i>

                    Department Information

                </h5>

                <small class="text-muted">
                    Enter the basic information of the academic department.
                </small>

            </div>


            <div class="card-body p-4">

                <div class="row g-4">

                    {{-- DEPARTMENT NAME --}}
                    <div class="col-md-8">

                        <label for="name"
                               class="form-label fw-semibold">

                            Department Name

                            <span class="text-danger">*</span>

                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g. Computer Science"
                               required>

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- DEPARTMENT CODE --}}
                    <div class="col-md-4">

                        <label for="code"
                               class="form-label fw-semibold">

                            Department Code

                            <span class="text-danger">*</span>

                        </label>

                        <input type="text"
                               id="code"
                               name="code"
                               value="{{ old('code') }}"
                               class="form-control @error('code') is-invalid @enderror"
                               placeholder="e.g. CS"
                               maxlength="20"
                               required>

                        <div class="form-text">
                            Example: CS, IT, ACC, MGT
                        </div>

                        @error('code')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             PROGRAMS
        ====================================================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="fw-bold mb-1">

                            <i class="bi bi-diagram-3-fill me-2"></i>

                            Academic Programs

                        </h5>

                        <small class="text-muted">

                            Add the programs offered by this department.

                        </small>

                    </div>


                    <button type="button"
                            class="btn btn-outline-primary"
                            id="addProgramBtn">

                        <i class="bi bi-plus-circle me-1"></i>

                        Add Another Program

                    </button>

                </div>

            </div>


            <div class="card-body p-4">


                {{-- PROGRAM CONTAINER --}}

                <div id="programsContainer">


                    {{-- =================================================
                         PROGRAM ITEM
                    ================================================== --}}

                    <div class="program-item border rounded-3 p-4 mb-4 bg-light">


                        {{-- PROGRAM HEADER --}}

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h6 class="fw-bold mb-0">

                                <i class="bi bi-mortarboard-fill me-2"></i>

                                Program #1

                            </h6>

                            <button type="button"
                                    class="btn btn-sm btn-outline-danger remove-program-btn d-none">

                                <i class="bi bi-trash me-1"></i>

                                Remove

                            </button>

                        </div>


                        <div class="row g-4">


                            {{-- PROGRAM NAME --}}
                            <div class="col-md-8">

                                <label class="form-label fw-semibold">

                                    Program Name

                                    <span class="text-danger">*</span>

                                </label>

                                <input type="text"
                                       name="programs[0][name]"
                                       value="{{ old('programs.0.name') }}"
                                       class="form-control"
                                       placeholder="e.g. Computer Science"
                                       required>

                            </div>


                            {{-- PROGRAM CODE --}}
                            <div class="col-md-4">

                                <label class="form-label fw-semibold">

                                    Program Code

                                    <span class="text-danger">*</span>

                                </label>

                                <input type="text"
                                       name="programs[0][code]"
                                       value="{{ old('programs.0.code') }}"
                                       class="form-control"
                                       placeholder="e.g. BSC-CS"
                                       maxlength="50"
                                       required>

                            </div>


                            {{-- PROGRAM LEVEL --}}
                            <div class="col-md-4">

                                <label class="form-label fw-semibold">

                                    Program Level

                                    <span class="text-danger">*</span>

                                </label>

                                <select name="programs[0][program_level]"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Select Level
                                    </option>

                                    <option value="Diploma"
                                        {{ old('programs.0.program_level') == 'Diploma' ? 'selected' : '' }}>
                                        Diploma
                                    </option>

                                    <option value="Degree"
                                        {{ old('programs.0.program_level') == 'Degree' ? 'selected' : '' }}>
                                        Degree
                                    </option>

                                    <option value="Masters"
                                        {{ old('programs.0.program_level') == 'Masters' ? 'selected' : '' }}>
                                        Masters
                                    </option>

                                    <option value="PhD"
                                        {{ old('programs.0.program_level') == 'PhD' ? 'selected' : '' }}>
                                        PhD
                                    </option>

                                </select>

                            </div>


                            {{-- STUDY MODE --}}
                            <div class="col-md-4">

                                <label class="form-label fw-semibold">

                                    Study Mode

                                    <span class="text-danger">*</span>

                                </label>

                                <select name="programs[0][study_mode]"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Select Study Mode
                                    </option>

                                    <option value="Regular"
                                        {{ old('programs.0.study_mode') == 'Regular' ? 'selected' : '' }}>
                                        Regular
                                    </option>

                                    <option value="Weekend"
                                        {{ old('programs.0.study_mode') == 'Weekend' ? 'selected' : '' }}>
                                        Weekend
                                    </option>

                                    <option value="Distance"
                                        {{ old('programs.0.study_mode') == 'Distance' ? 'selected' : '' }}>
                                        Distance
                                    </option>

                                </select>

                            </div>


                            {{-- DURATION --}}
                            <div class="col-md-2">

                                <label class="form-label fw-semibold">

                                    Duration

                                    <span class="text-danger">*</span>

                                </label>

                                <div class="input-group">

                                    <input type="number"
                                           name="programs[0][duration_years]"
                                           value="{{ old('programs.0.duration_years') }}"
                                           class="form-control"
                                           min="1"
                                           max="10"
                                           placeholder="4"
                                           required>

                                    <span class="input-group-text">
                                        Years
                                    </span>

                                </div>

                            </div>


                            {{-- TOTAL SEMESTERS --}}
                            <div class="col-md-2">

                                <label class="form-label fw-semibold">

                                    Semesters

                                    <span class="text-danger">*</span>

                                </label>

                                <input type="number"
                                       name="programs[0][total_semesters]"
                                       value="{{ old('programs.0.total_semesters') }}"
                                       class="form-control"
                                       min="1"
                                       max="20"
                                       placeholder="8"
                                       required>

                            </div>


                            {{-- STATUS --}}
                            <div class="col-md-4">

                                <label class="form-label fw-semibold">

                                    Status

                                    <span class="text-danger">*</span>

                                </label>

                                <select name="programs[0][status]"
                                        class="form-select"
                                        required>

                                    <option value="Active"
                                        {{ old('programs.0.status', 'Active') == 'Active' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="Inactive"
                                        {{ old('programs.0.status') == 'Inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- PROGRAM INFORMATION NOTE --}}

                <div class="alert alert-info mb-0">

                    <i class="bi bi-info-circle-fill me-2"></i>

                    You can add multiple programs to this department using
                    <strong>Add Another Program</strong>.

                </div>

            </div>

        </div>


        {{-- =====================================================
             ACTIONS
        ====================================================== --}}

        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('departments.index') }}"
               class="btn btn-light border">

                <i class="bi bi-x-circle me-1"></i>

                Cancel

            </a>


            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-check-circle me-1"></i>

                Create Department

            </button>

        </div>


    </form>

</div>


{{-- =========================================================
     PROGRAM JAVASCRIPT
========================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('programsContainer');

    const addButton = document.getElementById('addProgramBtn');

    let programIndex = 1;


    /*
    |--------------------------------------------------------------------------
    | Add Program
    |--------------------------------------------------------------------------
    */

    addButton.addEventListener('click', function () {

        const program = document.createElement('div');

        program.className = 'program-item border rounded-3 p-4 mb-4 bg-light';


        program.innerHTML = `

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h6 class="fw-bold mb-0">

                    <i class="bi bi-mortarboard-fill me-2"></i>

                    Program #${programIndex + 1}

                </h6>


                <button type="button"
                        class="btn btn-sm btn-outline-danger remove-program-btn">

                    <i class="bi bi-trash me-1"></i>

                    Remove

                </button>

            </div>


            <div class="row g-4">


                <div class="col-md-8">

                    <label class="form-label fw-semibold">

                        Program Name

                        <span class="text-danger">*</span>

                    </label>

                    <input type="text"
                           name="programs[${programIndex}][name]"
                           class="form-control"
                           placeholder="e.g. Computer Science"
                           required>

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">

                        Program Code

                        <span class="text-danger">*</span>

                    </label>

                    <input type="text"
                           name="programs[${programIndex}][code]"
                           class="form-control"
                           placeholder="e.g. BSC-CS"
                           maxlength="50"
                           required>

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">

                        Program Level

                        <span class="text-danger">*</span>

                    </label>

                    <select name="programs[${programIndex}][program_level]"
                            class="form-select"
                            required>

                        <option value="">
                            Select Level
                        </option>

                        <option value="Diploma">
                            Diploma
                        </option>

                        <option value="Degree">
                            Degree
                        </option>

                        <option value="Masters">
                            Masters
                        </option>

                        <option value="PhD">
                            PhD
                        </option>

                    </select>

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">

                        Study Mode

                        <span class="text-danger">*</span>

                    </label>

                    <select name="programs[${programIndex}][study_mode]"
                            class="form-select"
                            required>

                        <option value="">
                            Select Study Mode
                        </option>

                        <option value="Regular">
                            Regular
                        </option>

                        <option value="Weekend">
                            Weekend
                        </option>

                        <option value="Distance">
                            Distance
                        </option>

                    </select>

                </div>


                <div class="col-md-2">

                    <label class="form-label fw-semibold">

                        Duration

                        <span class="text-danger">*</span>

                    </label>

                    <div class="input-group">

                        <input type="number"
                               name="programs[${programIndex}][duration_years]"
                               class="form-control"
                               min="1"
                               max="10"
                               placeholder="4"
                               required>

                        <span class="input-group-text">
                            Years
                        </span>

                    </div>

                </div>


                <div class="col-md-2">

                    <label class="form-label fw-semibold">

                        Semesters

                        <span class="text-danger">*</span>

                    </label>

                    <input type="number"
                           name="programs[${programIndex}][total_semesters]"
                           class="form-control"
                           min="1"
                           max="20"
                           placeholder="8"
                           required>

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">

                        Status

                        <span class="text-danger">*</span>

                    </label>

                    <select name="programs[${programIndex}][status]"
                            class="form-select"
                            required>

                        <option value="Active">
                            Active
                        </option>

                        <option value="Inactive">
                            Inactive
                        </option>

                    </select>

                </div>

            </div>

        `;


        container.appendChild(program);


        programIndex++;


        updateRemoveButtons();

    });


    /*
    |--------------------------------------------------------------------------
    | Remove Program
    |--------------------------------------------------------------------------
    */

    container.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-program-btn');

        if (!button) {
            return;
        }


        const program = button.closest('.program-item');

        program.remove();


        renumberPrograms();

        updateRemoveButtons();

    });


    /*
    |--------------------------------------------------------------------------
    | Renumber Programs
    |--------------------------------------------------------------------------
    */

    function renumberPrograms() {

        const programs =
            container.querySelectorAll('.program-item');


        programs.forEach(function (program, index) {

            const heading =
                program.querySelector('h6');


            if (heading) {

                heading.innerHTML = `

                    <i class="bi bi-mortarboard-fill me-2"></i>

                    Program #${index + 1}

                `;

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Update Remove Buttons
    |--------------------------------------------------------------------------
    */

    function updateRemoveButtons() {

        const programs =
            container.querySelectorAll('.program-item');


        programs.forEach(function (program) {

            const removeButton =
                program.querySelector('.remove-program-btn');


            if (programs.length > 1) {

                removeButton.classList.remove('d-none');

            } else {

                removeButton.classList.add('d-none');

            }

        });

    }

});

</script>

@endsection