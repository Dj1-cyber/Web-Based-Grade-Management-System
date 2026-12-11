@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
{{-- =====================================================
    PAGE HEADER
====================================================== --}}

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">

            <i class="bi bi-pencil-square text-primary me-2"></i>

            Edit Student

        </h2>

        <p class="text-muted mb-0">

            Update student personal and academic information.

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
    EDIT FORM
====================================================== --}}

<form
    action="{{ route('students.update', $student) }}"
    method="POST">

    @csrf

    @method('PUT')


    {{-- =================================================
        BASIC INFORMATION
    ================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex align-items-center">

                <div
                    class="bg-primary bg-opacity-10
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

                        Update the student's personal information.

                    </small>

                </div>

            </div>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">


                {{-- STUDENT ID --}}

                <div class="col-md-6">

                    <label
                        for="student_id"
                        class="form-label fw-semibold">

                        Student ID

                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="text"
                        id="student_id"
                        name="student_id"
                        class="form-control @error('student_id') is-invalid @enderror"
                        value="{{ old('student_id', $student->student_id) }}"
                        required>

                    @error('student_id')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>



                {{-- NAME --}}

                <div class="col-md-6">

                    <label
                        for="name"
                        class="form-label fw-semibold">

                        Full Name

                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $student->name) }}"
                        required>

                    @error('name')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>



                {{-- EMAIL --}}

                <div class="col-md-6">

                    <label
                        for="email"
                        class="form-label fw-semibold">

                        Email Address

                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $student->email) }}"
                        required>

                    @error('email')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>



                {{-- PHONE --}}

                <div class="col-md-6">

                    <label
                        for="phone"
                        class="form-label fw-semibold">

                        Phone Number

                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $student->phone) }}"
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

                <div
                    class="bg-success bg-opacity-10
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

                        Select the department and academic program.
                        Program details are filled automatically.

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

                    <label
                        for="department_id"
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
                                {{ old(
                                    'department_id',
                                    $student->department_id
                                ) == $department->id
                                    ? 'selected'
                                    : '' }}>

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

                    <label
                        for="program_id"
                        class="form-label fw-semibold">

                        Academic Program

                        <span class="text-danger">*</span>

                    </label>

                    <select
                        id="program_id"
                        name="program_id"
                        class="form-select @error('program_id') is-invalid @enderror"
                        required>

                        <option value="">

                            Select Academic Program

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
                    PROGRAM DETAILS
                ================================================== --}}

                <div class="col-md-3">

                    <label
                        for="program_level_display"
                        class="form-label fw-semibold">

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

                    <label
                        for="study_mode_display"
                        class="form-label fw-semibold">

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

                    <label
                        for="duration_display"
                        class="form-label fw-semibold">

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

                    <label
                        for="semesters_display"
                        class="form-label fw-semibold">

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
                    SECTION
                ================================================== --}}

                <div class="col-md-6">

                    <label
                        for="section_id"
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

                    <label
                        for="academic_year_display"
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

                    <label
                        for="semester_display"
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
                    STATUS
                ================================================== --}}

                <div class="col-md-6">

                    <label
                        for="status"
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
                                {{ old(
                                    'status',
                                    $student->status
                                ) == $status
                                    ? 'selected'
                                    : '' }}>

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

                <a
                    href="{{ route('students.index') }}"
                    class="btn btn-light border">

                    <i class="bi bi-x-circle me-1"></i>

                    Cancel

                </a>


                <button
                    type="submit"
                    class="btn btn-primary px-4">

                    <i class="bi bi-check-circle-fill me-1"></i>

                    Update Student

                </button>

            </div>

        </div>

    </div>

</form>
```

</div>

{{-- =========================================================
DEPARTMENT → PROGRAM → SECTION → DETAILS
========================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const departmentSelect =
        document.getElementById('department_id');

    const programSelect =
        document.getElementById('program_id');

    const programLevelDisplay =
        document.getElementById('program_level_display');

    const studyModeDisplay =
        document.getElementById('study_mode_display');

    const durationDisplay =
        document.getElementById('duration_display');

    const semestersDisplay =
        document.getElementById('semesters_display');

    const sectionSelect =
        document.getElementById('section_id');

    const academicYearDisplay =
        document.getElementById('academic_year_display');

    const semesterDisplay =
        document.getElementById('semester_display');


    /*
    |--------------------------------------------------------------------------
    | Existing / Old Values
    |--------------------------------------------------------------------------
    */

    const existingProgramId =
        @json(old('program_id', $student->program_id));

    const existingDepartmentId =
        @json(old('department_id', $student->department_id));

    const existingSectionId =
        @json(old('section_id', $student->section_id));


    /*
    |--------------------------------------------------------------------------
    | Clear Program Details
    |--------------------------------------------------------------------------
    */

    function clearProgramDetails() {

        programLevelDisplay.value = '';
        studyModeDisplay.value = '';
        durationDisplay.value = '';
        semestersDisplay.value = '';

    }


    /*
    |--------------------------------------------------------------------------
    | Fill Program Details
    |--------------------------------------------------------------------------
    */

    function fillProgramDetails(program) {

        programLevelDisplay.value =
            program.program_level ?? '';

        studyModeDisplay.value =
            program.study_mode ?? '';

        durationDisplay.value =
            program.duration_years !== null &&
            program.duration_years !== undefined
                ? program.duration_years +
                  (Number(program.duration_years) === 1
                    ? ' Year'
                    : ' Years')
                : '';

        semestersDisplay.value =
            program.total_semesters !== null &&
            program.total_semesters !== undefined
                ? program.total_semesters
                : '';

    }


    /*
    |--------------------------------------------------------------------------
    | Clear Section Details
    |--------------------------------------------------------------------------
    */

    function clearSectionDetails() {

        academicYearDisplay.value = '';
        semesterDisplay.value = '';

    }


    /*
    |--------------------------------------------------------------------------
    | Load Sections
    |--------------------------------------------------------------------------
    */

    function loadSections(
        programId,
        selectedSectionId = null
    ) {

        sectionSelect.innerHTML = `
            <option value="">
                Loading sections...
            </option>
        `;

        sectionSelect.disabled = true;

        clearSectionDetails();


        /*
        |--------------------------------------------------------------------------
        | No Program Selected
        |--------------------------------------------------------------------------
        */

        if (!programId) {

            sectionSelect.innerHTML = `
                <option value="">
                    Select Program First
                </option>
            `;

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Fetch Sections
        |--------------------------------------------------------------------------
        */

        fetch(
            `/programs/${programId}/sections`,
            {
                method: 'GET',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }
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

            sectionSelect.innerHTML = `
                <option value="">
                    Select Section
                </option>
            `;


            /*
            |--------------------------------------------------------------------------
            | No Sections
            |--------------------------------------------------------------------------
            */

            if (!sections.length) {

                sectionSelect.innerHTML = `
                    <option value="">
                        No sections available
                    </option>
                `;

                sectionSelect.disabled = true;

                clearSectionDetails();

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Add Sections
            |--------------------------------------------------------------------------
            */

            sections.forEach(section => {

                const option =
                    document.createElement('option');


                option.value =
                    section.id;


                option.textContent =
                    `${section.name} — ` +
                    `${section.academic_year ?? 'N/A'} — ` +
                    `${section.semester ?? 'N/A'}`;


                option.dataset.academicYear =
                    section.academic_year ?? '';


                option.dataset.semester =
                    section.semester ?? '';


                /*
                |--------------------------------------------------------------------------
                | Select Existing Section
                |--------------------------------------------------------------------------
                */

                if (
                    selectedSectionId !== null &&
                    selectedSectionId !== '' &&
                    String(section.id) ===
                    String(selectedSectionId)
                ) {

                    option.selected = true;

                }


                sectionSelect.appendChild(option);

            });


            sectionSelect.disabled = false;

            updateSectionDetails();

        })

        .catch(error => {

            console.error(error);

            sectionSelect.innerHTML = `
                <option value="">
                    Unable to load sections
                </option>
            `;

            sectionSelect.disabled = true;

            clearSectionDetails();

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

            clearSectionDetails();

            return;

        }


        academicYearDisplay.value =
            selectedOption.dataset.academicYear || '';


        semesterDisplay.value =
            selectedOption.dataset.semester || '';

    }


    /*
    |--------------------------------------------------------------------------
    | Load Programs
    |--------------------------------------------------------------------------
    */

    function loadPrograms(
        departmentId,
        selectedProgramId = null
    ) {

        clearProgramDetails();

        sectionSelect.innerHTML = `
            <option value="">
                Select Program First
            </option>
        `;

        sectionSelect.disabled = true;

        clearSectionDetails();


        programSelect.innerHTML = `
            <option value="">
                Loading programs...
            </option>
        `;

        programSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | No Department Selected
        |--------------------------------------------------------------------------
        */

        if (!departmentId) {

            programSelect.innerHTML = `
                <option value="">
                    Select Academic Program
                </option>
            `;

            programSelect.disabled = false;

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Fetch Programs
        |--------------------------------------------------------------------------
        */

        fetch(
            `/departments/${departmentId}/programs/data`,
            {
                method: 'GET',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }
        )

        .then(response => {

            if (!response.ok) {

                throw new Error(
                    'Failed to load academic programs.'
                );

            }

            return response.json();

        })

        .then(programs => {

            /*
            |--------------------------------------------------------------------------
            | Reset Program Dropdown
            |--------------------------------------------------------------------------
            */

            programSelect.innerHTML = `
                <option value="">
                    Select Academic Program
                </option>
            `;


            /*
            |--------------------------------------------------------------------------
            | No Programs
            |--------------------------------------------------------------------------
            */

            if (!programs.length) {

                programSelect.innerHTML = `
                    <option value="">
                        No programs available
                    </option>
                `;

                programSelect.disabled = true;

                clearProgramDetails();

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Add Programs
            |--------------------------------------------------------------------------
            */

            programs.forEach(program => {

                const option =
                    document.createElement('option');


                option.value =
                    program.id;


                option.textContent =
                    `${program.name} ` +
                    `(${program.code ?? 'N/A'}) — ` +
                    `${program.program_level ?? 'N/A'} — ` +
                    `${program.study_mode ?? 'N/A'}`;


                option.dataset.program =
                    JSON.stringify(program);


                /*
                |--------------------------------------------------------------------------
                | Select Existing Program
                |--------------------------------------------------------------------------
                */

                if (
                    selectedProgramId !== null &&
                    selectedProgramId !== '' &&
                    String(program.id) ===
                    String(selectedProgramId)
                ) {

                    option.selected = true;

                    fillProgramDetails(program);

                }


                programSelect.appendChild(option);

            });


            /*
            |--------------------------------------------------------------------------
            | Check Existing Program
            |--------------------------------------------------------------------------
            */

            const existingProgramExists =
                programs.some(
                    program =>
                        String(program.id) ===
                        String(selectedProgramId)
                );


            /*
            |--------------------------------------------------------------------------
            | Load Existing Section
            |--------------------------------------------------------------------------
            */

            if (
                selectedProgramId &&
                existingProgramExists
            ) {

                loadSections(
                    selectedProgramId,
                    existingSectionId
                );

            }


            /*
            |--------------------------------------------------------------------------
            | Clear Details If Program Does Not Exist
            |--------------------------------------------------------------------------
            */

            if (
                !selectedProgramId ||
                !existingProgramExists
            ) {

                clearProgramDetails();

            }


            /*
            |--------------------------------------------------------------------------
            | Enable Program Dropdown
            |--------------------------------------------------------------------------
            */

            programSelect.disabled = false;

        })

        .catch(error => {

            console.error(error);

            programSelect.innerHTML = `
                <option value="">
                    Unable to load programs
                </option>
            `;

            programSelect.disabled = true;

            clearProgramDetails();

            sectionSelect.innerHTML = `
                <option value="">
                    Unable to load sections
                </option>
            `;

            sectionSelect.disabled = true;

            clearSectionDetails();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Program Change
    |--------------------------------------------------------------------------
    */

    programSelect.addEventListener(
        'change',
        function () {

            const selectedOption =
                this.options[this.selectedIndex];


            /*
            |--------------------------------------------------------------------------
            | No Program Selected
            |--------------------------------------------------------------------------
            */

            if (
                !selectedOption ||
                !selectedOption.dataset.program
            ) {

                clearProgramDetails();

                sectionSelect.innerHTML = `
                    <option value="">
                        Select Program First
                    </option>
                `;

                sectionSelect.disabled = true;

                clearSectionDetails();

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Read Program Details
            |--------------------------------------------------------------------------
            */

            try {

                const program =
                    JSON.parse(
                        selectedOption.dataset.program
                    );


                /*
                |--------------------------------------------------------------------------
                | Fill Program Details
                |--------------------------------------------------------------------------
                */

                fillProgramDetails(program);


                /*
                |--------------------------------------------------------------------------
                | Load Sections For Selected Program
                |--------------------------------------------------------------------------
                */

                loadSections(
                    this.value,
                    null
                );

            }

            catch (error) {

                console.error(
                    'Unable to read program details.',
                    error
                );

                clearProgramDetails();

                sectionSelect.innerHTML = `
                    <option value="">
                        Unable to load sections
                    </option>
                `;

                sectionSelect.disabled = true;

                clearSectionDetails();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Section Change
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
    | Department Change
    |--------------------------------------------------------------------------
    */

    departmentSelect.addEventListener(
        'change',
        function () {

            const departmentId =
                this.value;


            /*
            |--------------------------------------------------------------------------
            | Department Changes
            |--------------------------------------------------------------------------
            | Old Program and Section must be cleared.
            |--------------------------------------------------------------------------
            */

            loadPrograms(
                departmentId,
                null
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Initial Edit Load
    |--------------------------------------------------------------------------
    |
    | Existing Department:
    |      Automatically selected
    |
    | Existing Program:
    |      Automatically loaded and selected
    |
    | Existing Section:
    |      Automatically loaded and selected
    |
    */

    if (existingDepartmentId) {

        loadPrograms(
            existingDepartmentId,
            existingProgramId
        );

    }

});

</script>

@endsection
