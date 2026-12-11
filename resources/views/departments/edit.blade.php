@extends('layouts.app')

@section('content')

<div class="container-fluid">

{{-- PAGE HEADER --}}
<div class="mb-4">

<a href="{{ route('departments.index') }}"
   class="btn btn-light border shadow-sm px-3 py-2 d-inline-flex align-items-center gap-2">

    <i class="bi bi-arrow-left"></i>

    <span class="fw-semibold">
        Back to Departments
    </span>

</a>


<h2 class="fw-bold mt-4 mb-1">
    Edit Department
</h2>

<p class="text-muted mb-0">
    Update department information and manage its academic programs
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
<form action="{{ route('departments.update', $department) }}"
      method="POST"
      id="departmentForm">

    @csrf

    @method('PUT')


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
                Update the basic information of the academic department.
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
                           value="{{ old('name', $department->name) }}"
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
                           value="{{ old('code', $department->code) }}"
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
         ACADEMIC PROGRAMS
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

                        Update existing programs or add new programs
                        to this department.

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


            <div id="programsContainer">

                @forelse($department->programs as $index => $program)

                    {{-- =================================================
                         EXISTING PROGRAM
                    ================================================== --}}

                    <div class="program-item border rounded-3 p-4 mb-4 bg-light">


                        {{-- PROGRAM HEADER --}}

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h6 class="fw-bold mb-0 program-heading">

                                <i class="bi bi-mortarboard-fill me-2"></i>

                                Program #{{ $index + 1 }}

                            </h6>


                            <button type="button"
                                    class="btn btn-sm btn-outline-danger remove-program-btn">

                                <i class="bi bi-trash me-1"></i>

                                Remove

                            </button>

                        </div>


                        {{-- PROGRAM ID --}}

                        <input type="hidden"
                               name="programs[{{ $index }}][id]"
                               value="{{ $program->id }}">


                        <div class="row g-4">


                            {{-- PROGRAM NAME --}}
                            <div class="col-md-8">

                                <label class="form-label fw-semibold">

                                    Program Name

                                    <span class="text-danger">*</span>

                                </label>

                                <input type="text"
                                       name="programs[{{ $index }}][name]"
                                       value="{{ old('programs.' . $index . '.name', $program->name) }}"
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
                                       name="programs[{{ $index }}][code]"
                                       value="{{ old('programs.' . $index . '.code', $program->code) }}"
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

                                <select name="programs[{{ $index }}][program_level]"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Select Level
                                    </option>

                                    <option value="Diploma"
                                        {{ old('programs.' . $index . '.program_level', $program->program_level) == 'Diploma' ? 'selected' : '' }}>
                                        Diploma
                                    </option>

                                    <option value="Degree"
                                        {{ old('programs.' . $index . '.program_level', $program->program_level) == 'Degree' ? 'selected' : '' }}>
                                        Degree
                                    </option>

                                    <option value="Masters"
                                        {{ old('programs.' . $index . '.program_level', $program->program_level) == 'Masters' ? 'selected' : '' }}>
                                        Masters
                                    </option>

                                    <option value="PhD"
                                        {{ old('programs.' . $index . '.program_level', $program->program_level) == 'PhD' ? 'selected' : '' }}>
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

                                <select name="programs[{{ $index }}][study_mode]"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Select Study Mode
                                    </option>

                                    <option value="Regular"
                                        {{ old('programs.' . $index . '.study_mode', $program->study_mode) == 'Regular' ? 'selected' : '' }}>
                                        Regular
                                    </option>

                                    <option value="Weekend"
                                        {{ old('programs.' . $index . '.study_mode', $program->study_mode) == 'Weekend' ? 'selected' : '' }}>
                                        Weekend
                                    </option>

                                    <option value="Distance"
                                        {{ old('programs.' . $index . '.study_mode', $program->study_mode) == 'Distance' ? 'selected' : '' }}>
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
                                           name="programs[{{ $index }}][duration_years]"
                                           value="{{ old('programs.' . $index . '.duration_years', $program->duration_years) }}"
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
                                       name="programs[{{ $index }}][total_semesters]"
                                       value="{{ old('programs.' . $index . '.total_semesters', $program->total_semesters) }}"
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

                                <select name="programs[{{ $index }}][status]"
                                        class="form-select"
                                        required>

                                    <option value="Active"
                                        {{ old('programs.' . $index . '.status', $program->status) == 'Active' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="Inactive"
                                        {{ old('programs.' . $index . '.status', $program->status) == 'Inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- NO PROGRAMS --}}

                    <div id="noProgramsMessage"
                         class="border rounded-3 p-4 text-center bg-light mb-4">

                        <i class="bi bi-diagram-3 display-6 text-muted"></i>

                        <h6 class="fw-semibold mt-3 mb-1">

                            No Programs Yet

                        </h6>

                        <p class="text-muted mb-0">

                            This department does not have any academic
                            programs yet.

                        </p>

                    </div>

                @endforelse

            </div>


            {{-- INFORMATION NOTE --}}

            <div class="alert alert-info mb-0">

                <i class="bi bi-info-circle-fill me-2"></i>

                You can update existing programs, remove programs,
                or add new programs to this department.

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

            Update Department

        </button>

    </div>


</form>
```

</div>

{{-- =========================================================
PROGRAM JAVASCRIPT
========================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const container =
        document.getElementById('programsContainer');

    const addButton =
        document.getElementById('addProgramBtn');

    let programIndex =
        {{ $department->programs->count() }};


    /*
    |--------------------------------------------------------------------------
    | Add New Program
    |--------------------------------------------------------------------------
    */

    addButton.addEventListener('click', function () {

        const noProgramsMessage =
            document.getElementById('noProgramsMessage');

        if (noProgramsMessage) {

            noProgramsMessage.remove();

        }


        const program =
            document.createElement('div');

        program.className =
            'program-item border rounded-3 p-4 mb-4 bg-light';


        program.innerHTML = `

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h6 class="fw-bold mb-0 program-heading">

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

        updateProgramNumbers();

    });


    /*
    |--------------------------------------------------------------------------
    | Remove Program
    |--------------------------------------------------------------------------
    */

    container.addEventListener('click', function (event) {

        const button =
            event.target.closest('.remove-program-btn');

        if (!button) {
            return;
        }


        const program =
            button.closest('.program-item');

        if (!program) {
            return;
        }


        program.remove();

        updateProgramNumbers();

    });


    /*
    |--------------------------------------------------------------------------
    | Renumber Programs
    |--------------------------------------------------------------------------
    */

    function updateProgramNumbers() {

        const programs =
            container.querySelectorAll('.program-item');


        programs.forEach(function (program, index) {

            const heading =
                program.querySelector('.program-heading');


            if (heading) {

                heading.innerHTML = `

                    <i class="bi bi-mortarboard-fill me-2"></i>

                    Program #${index + 1}

                `;

            }

        });

    }

});

</script>

@endsection
