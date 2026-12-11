@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                <i class="bi bi-person-plus-fill text-primary me-2"></i>
                Add Student
            </h2>

            <p class="text-muted mb-0">
                Register a new student and provide academic information.
            </p>

        </div>

        <a href="{{ route('students.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Students

        </a>

    </div>


    {{-- =====================================================
        VALIDATION ERRORS
    ====================================================== --}}

    @if ($errors->any())

        <div class="alert alert-danger border-0 shadow-sm">

            <div class="fw-semibold mb-2">

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                Please correct the following errors:

            </div>

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =====================================================
        STUDENT FORM
    ====================================================== --}}

    <form action="{{ route('students.store') }}"
          method="POST">

        @csrf


        {{-- =================================================
            BASIC INFORMATION
        ================================================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex align-items-center">

                    <div class="bg-primary bg-opacity-10
                                text-primary rounded-circle
                                d-flex align-items-center
                                justify-content-center me-3"
                         style="width:45px;height:45px;">

                        <i class="bi bi-person-vcard-fill fs-5"></i>

                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Basic Information
                        </h5>

                        <small class="text-muted">
                            Enter the student's personal information.
                        </small>

                    </div>

                </div>

            </div>


            <div class="card-body p-4">

                <div class="row g-4">


                    {{-- NAME --}}

                    <div class="col-md-6">

                        <label for="name"
                               class="form-label fw-semibold">

                            Full Name

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Enter student's full name"
                            required>

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- EMAIL --}}

                    <div class="col-md-6">

                        <label for="email"
                               class="form-label fw-semibold">

                            Email Address

                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="student@example.com">

                        @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- PHONE --}}

                    <div class="col-md-6">

                        <label for="phone"
                               class="form-label fw-semibold">

                            Phone Number

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}"
                            placeholder="e.g. 0911223344"
                            required>

                        @error('phone')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>

        </div>



        {{-- =================================================
            ACADEMIC INFORMATION
        ================================================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex align-items-center">

                    <div class="bg-success bg-opacity-10
                                text-success rounded-circle
                                d-flex align-items-center
                                justify-content-center me-3"
                         style="width:45px;height:45px;">

                        <i class="bi bi-mortarboard-fill fs-5"></i>

                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Academic Information
                        </h5>

                        <small class="text-muted">
                            Select the department, academic program and section.
                        </small>

                    </div>

                </div>

            </div>


            <div class="card-body p-4">

                <div class="row g-4">


                    {{-- =================================================
                        DEPARTMENT
                    ================================================== --}}

                    <div class="col-md-6">

                        <label for="department_id"
                               class="form-label fw-semibold">

                            Department

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            id="department_id"
                            name="department_id"
                            class="form-select @error('department_id') is-invalid @enderror"
                            required>

                            <option value="">
                                Select Department
                            </option>

                            @foreach ($departments as $department)

                                <option
                                    value="{{ $department->id }}"
                                    {{ old('department_id') == $department->id ? 'selected' : '' }}>

                                    {{ $department->name }}

                                    @if($department->code)
                                        ({{ $department->code }})
                                    @endif

                                </option>

                            @endforeach

                        </select>

                        @error('department_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- =================================================
                        PROGRAM
                    ================================================== --}}

                    <div class="col-md-6">

                        <label for="program_id"
                               class="form-label fw-semibold">

                            Academic Program

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            id="program_id"
                            name="program_id"
                            class="form-select @error('program_id') is-invalid @enderror"
                            required
                            disabled>

                            <option value="">
                                Select Department First
                            </option>

                        </select>

                        @error('program_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                        <small class="text-muted">
                            Programs are filtered according to the selected department.
                        </small>

                    </div>



                    {{-- =================================================
                        SECTION
                    ================================================== --}}

                    <div class="col-md-6">

                        <label for="section_id"
                               class="form-label fw-semibold">

                            Section

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            id="section_id"
                            name="section_id"
                            class="form-select @error('section_id') is-invalid @enderror"
                            required
                            disabled>

                            <option value="">
                                Select Program First
                            </option>

                        </select>

                        @error('section_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                        <small class="text-muted">
                            Sections are filtered according to the selected academic program.
                        </small>

                    </div>



                    {{-- =================================================
                        ACADEMIC YEAR
                    ================================================== --}}

                    <div class="col-md-3">

                        <label for="academic_year_display"
                               class="form-label fw-semibold">

                            Academic Year

                        </label>

                        <input
                            type="text"
                            id="academic_year_display"
                            class="form-control bg-light"
                            placeholder="Auto-filled"
                            readonly>

                    </div>



                    {{-- =================================================
                        SEMESTER
                    ================================================== --}}

                    <div class="col-md-3">

                        <label for="semester_display"
                               class="form-label fw-semibold">

                            Semester

                        </label>

                        <input
                            type="text"
                            id="semester_display"
                            class="form-control bg-light"
                            placeholder="Auto-filled"
                            readonly>

                    </div>



                    {{-- =================================================
                        PROGRAM DETAILS
                    ================================================== --}}

                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Program Level
                        </label>

                        <input
                            type="text"
                            id="program_level_display"
                            class="form-control bg-light"
                            placeholder="Auto-filled"
                            readonly>

                    </div>


                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Study Mode
                        </label>

                        <input
                            type="text"
                            id="study_mode_display"
                            class="form-control bg-light"
                            placeholder="Auto-filled"
                            readonly>

                    </div>


                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Duration
                        </label>

                        <input
                            type="text"
                            id="duration_display"
                            class="form-control bg-light"
                            placeholder="Auto-filled"
                            readonly>

                    </div>


                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Total Semesters
                        </label>

                        <input
                            type="text"
                            id="semesters_display"
                            class="form-control bg-light"
                            placeholder="Auto-filled"
                            readonly>

                    </div>



                    {{-- =================================================
                        STATUS
                    ================================================== --}}

                    <div class="col-md-6">

                        <label for="status"
                               class="form-label fw-semibold">

                            Student Status

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                            <option value="">
                                Select Status
                            </option>

                            @foreach ($statuses as $status)

                                <option
                                    value="{{ $status }}"
                                    {{ old('status', 'Active') == $status ? 'selected' : '' }}>

                                    {{ $status }}

                                </option>

                            @endforeach

                        </select>

                        @error('status')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>

        </div>



        {{-- =================================================
            FORM ACTIONS
        ================================================== --}}

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('students.index') }}"
                       class="btn btn-light border">

                        <i class="bi bi-x-circle me-1"></i>

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary px-4">

                        <i class="bi bi-check-circle-fill me-1"></i>

                        Save Student

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>


{{-- =====================================================
    DEPARTMENT → PROGRAM → SECTION SCRIPT
====================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const departmentSelect =
        document.getElementById('department_id');

    const programSelect =
        document.getElementById('program_id');

    const sectionSelect =
        document.getElementById('section_id');


    const programLevelDisplay =
        document.getElementById('program_level_display');

    const studyModeDisplay =
        document.getElementById('study_mode_display');

    const durationDisplay =
        document.getElementById('duration_display');

    const semestersDisplay =
        document.getElementById('semesters_display');


    const academicYearDisplay =
        document.getElementById('academic_year_display');

    const semesterDisplay =
        document.getElementById('semester_display');


    /*
    |--------------------------------------------------------------------------
    | Reset Program Details
    |--------------------------------------------------------------------------
    */

    function resetProgramDetails() {

        programLevelDisplay.value = '';
        studyModeDisplay.value = '';
        durationDisplay.value = '';
        semestersDisplay.value = '';

    }


    /*
    |--------------------------------------------------------------------------
    | Reset Section Details
    |--------------------------------------------------------------------------
    */

    function resetSectionDetails() {

        academicYearDisplay.value = '';
        semesterDisplay.value = '';

    }


    /*
    |--------------------------------------------------------------------------
    | Reset Section Dropdown
    |--------------------------------------------------------------------------
    */

    function resetSectionSelect(message = 'Select Program First') {

        sectionSelect.innerHTML =
            `<option value="">${message}</option>`;

        sectionSelect.disabled = true;

        resetSectionDetails();

    }


    /*
    |--------------------------------------------------------------------------
    | Load Programs
    |--------------------------------------------------------------------------
    */

    function loadPrograms(departmentId, selectedProgramId = null) {

        programSelect.innerHTML =
            '<option value="">Loading programs...</option>';

        programSelect.disabled = true;

        resetProgramDetails();

        resetSectionSelect();


        if (!departmentId) {

            programSelect.innerHTML =
                '<option value="">Select Department First</option>';

            return;

        }


fetch(
    "{{ url('/departments') }}/" +
    departmentId +
    "/programs/data"
)
        .then(response => {

            if (!response.ok) {

                throw new Error(
                    'Failed to load programs.'
                );

            }

            return response.json();

        })

        .then(programs => {

            programSelect.innerHTML =
                '<option value="">Select Academic Program</option>';


            if (programs.length === 0) {

                programSelect.innerHTML =
                    '<option value="">No active programs found</option>';

                programSelect.disabled = true;

                return;

            }


            programs.forEach(program => {

                const option =
                    document.createElement('option');


                option.value =
                    program.id;


                /*
                |--------------------------------------------------------------------------
                | Program Dropdown Display
                |--------------------------------------------------------------------------
                */

                option.textContent =
                    `${program.name} ` +
                    `(${program.code ?? 'N/A'}) — ` +
                    `${program.program_level ?? 'N/A'} — ` +
                    `${program.study_mode ?? 'N/A'}`;


                /*
                |--------------------------------------------------------------------------
                | Store Program Details
                |--------------------------------------------------------------------------
                */

                option.dataset.level =
                    program.program_level ?? '';

                option.dataset.studyMode =
                    program.study_mode ?? '';

                option.dataset.duration =
                    program.duration_years ?? '';

                option.dataset.semesters =
                    program.total_semesters ?? '';


                /*
                |--------------------------------------------------------------------------
                | Select Program After Validation Error
                |--------------------------------------------------------------------------
                */

                if (
                    selectedProgramId &&
                    String(selectedProgramId) ===
                    String(program.id)
                ) {

                    option.selected = true;

                }


                programSelect.appendChild(option);

            });


            programSelect.disabled = false;


            /*
            |--------------------------------------------------------------------------
            | Display Selected Program Details
            |--------------------------------------------------------------------------
            */

            if (selectedProgramId) {

                updateProgramDetails();

                loadSections(
                    selectedProgramId,
                    @json(old('section_id'))
                );

            }

        })

        .catch(error => {

            console.error(error);

            programSelect.innerHTML =
                '<option value="">Unable to load programs</option>';

            programSelect.disabled = true;

            resetProgramDetails();

            resetSectionSelect();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Update Program Details
    |--------------------------------------------------------------------------
    */

    function updateProgramDetails() {

        const selectedOption =
            programSelect.options[
                programSelect.selectedIndex
            ];


        if (
            !selectedOption ||
            !selectedOption.value
        ) {

            resetProgramDetails();

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Program Level
        |--------------------------------------------------------------------------
        */

        programLevelDisplay.value =
            selectedOption.dataset.level || '';


        /*
        |--------------------------------------------------------------------------
        | Study Mode
        |--------------------------------------------------------------------------
        */

        studyModeDisplay.value =
            selectedOption.dataset.studyMode || '';


        /*
        |--------------------------------------------------------------------------
        | Duration
        |--------------------------------------------------------------------------
        */

        const duration =
            selectedOption.dataset.duration;


        durationDisplay.value =
            duration
                ? duration +
                  (
                      Number(duration) === 1
                          ? ' Year'
                          : ' Years'
                  )
                : '';


        /*
        |--------------------------------------------------------------------------
        | Total Semesters
        |--------------------------------------------------------------------------
        */

        const semesters =
            selectedOption.dataset.semesters;


        semestersDisplay.value =
            semesters
                ? semesters +
                  (
                      Number(semesters) === 1
                          ? ' Semester'
                          : ' Semesters'
                  )
                : '';

    }


    /*
    |--------------------------------------------------------------------------
    | Load Sections
    |--------------------------------------------------------------------------
    */

    function loadSections(programId, selectedSectionId = null) {

        sectionSelect.innerHTML =
            '<option value="">Loading sections...</option>';

        sectionSelect.disabled = true;

        resetSectionDetails();


        if (!programId) {

            resetSectionSelect();

            return;

        }


        fetch(
            "{{ url('/programs') }}/" +
            programId +
            "/sections"
        )
        .then(response => {

            if (!response.ok) {

                throw new Error(
                    'Failed to load sections.'
                );

            }

            return response.json();

        })

        .then(sections => {

            sectionSelect.innerHTML =
                '<option value="">Select Section</option>';


            if (sections.length === 0) {

                sectionSelect.innerHTML =
                    '<option value="">No sections found</option>';

                sectionSelect.disabled = true;

                return;

            }


            sections.forEach(section => {

                const option =
                    document.createElement('option');


                option.value =
                    section.id;


                /*
                |--------------------------------------------------------------------------
                | Section Dropdown Display
                |--------------------------------------------------------------------------
                |
                | Example:
                |
                | Section A — 2025/26 — Semester I
                |
                */

                option.textContent =
                    `${section.name} — ` +
                    `${section.academic_year ?? 'N/A'} — ` +
                    `${section.semester ?? 'N/A'}`;


                /*
                |--------------------------------------------------------------------------
                | Store Section Academic Information
                |--------------------------------------------------------------------------
                */

                option.dataset.academicYear =
                    section.academic_year ?? '';

                option.dataset.semester =
                    section.semester ?? '';


                /*
                |--------------------------------------------------------------------------
                | Select Section After Validation Error
                |--------------------------------------------------------------------------
                */

                if (
                    selectedSectionId &&
                    String(selectedSectionId) ===
                    String(section.id)
                ) {

                    option.selected = true;

                }


                sectionSelect.appendChild(option);

            });


            sectionSelect.disabled = false;


            /*
            |--------------------------------------------------------------------------
            | Display Selected Section Details
            |--------------------------------------------------------------------------
            */

            if (selectedSectionId) {

                updateSectionDetails();

            }

        })

        .catch(error => {

            console.error(error);

            sectionSelect.innerHTML =
                '<option value="">Unable to load sections</option>';

            sectionSelect.disabled = true;

            resetSectionDetails();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Update Section Details
    |--------------------------------------------------------------------------
    */

    function updateSectionDetails() {

        const selectedOption =
            sectionSelect.options[
                sectionSelect.selectedIndex
            ];


        if (
            !selectedOption ||
            !selectedOption.value
        ) {

            resetSectionDetails();

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Academic Year
        |--------------------------------------------------------------------------
        */

        academicYearDisplay.value =
            selectedOption.dataset.academicYear || '';


        /*
        |--------------------------------------------------------------------------
        | Semester
        |--------------------------------------------------------------------------
        */

        semesterDisplay.value =
            selectedOption.dataset.semester || '';

    }


    /*
    |--------------------------------------------------------------------------
    | Department Changed
    |--------------------------------------------------------------------------
    */

    departmentSelect.addEventListener(
        'change',
        function () {

            loadPrograms(this.value);

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Program Changed
    |--------------------------------------------------------------------------
    */

    programSelect.addEventListener(
        'change',
        function () {

            updateProgramDetails();

            loadSections(this.value);

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Section Changed
    |--------------------------------------------------------------------------
    */

    sectionSelect.addEventListener(
        'change',
        function () {

            updateSectionDetails();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Restore Old Values After Validation Error
    |--------------------------------------------------------------------------
    */

    const oldDepartment =
        @json(old('department_id'));

    const oldProgram =
        @json(old('program_id'));

    const oldSection =
        @json(old('section_id'));


    if (oldDepartment) {

        departmentSelect.value =
            oldDepartment;

        loadPrograms(
            oldDepartment,
            oldProgram
        );

    }

});

</script>

@endsection

