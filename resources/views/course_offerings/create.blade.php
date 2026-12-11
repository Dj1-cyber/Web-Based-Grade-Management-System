@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

{{-- ============================================================
    HEADER
============================================================= --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold text-primary mb-1">
            Create Course Offering
        </h2>

        <p class="text-muted mb-0">
            Assign a course to a section and teacher for an academic period.
        </p>
    </div>

    <div>
        <a href="{{ route('course-offerings.index') }}"
           class="btn btn-secondary">
            Back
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
    COURSE OFFERING FORM
============================================================= --}}
<div class="card shadow-sm border-0">

    <div class="card-header bg-primary text-white py-3">
        <strong>Course Offering Information</strong>
    </div>

    <div class="card-body">

        <form action="{{ route('course-offerings.store') }}"
              method="POST">

            @csrf


            {{-- =================================================
                DEPARTMENT
            ================================================== --}}
            <div class="mb-3">

                <label for="department_id"
                       class="form-label fw-semibold">

                    Department

                </label>

                <select name="department_id"
                        id="department_id"
                        class="form-select"
                        required>

                    <option value="">
                        Select Department
                    </option>

                    @foreach($departments as $department)

                        <option value="{{ $department->id }}"
                            {{ old('department_id') == $department->id ? 'selected' : '' }}>

                            {{ $department->name }}
                            ({{ $department->code }})

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- =================================================
                PROGRAM
            ================================================== --}}
            <div class="mb-3">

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
                        Select Department First
                    </option>

                </select>

            </div>


            {{-- =================================================
                SECTION
            ================================================== --}}
            <div class="mb-3">

                <label for="section_id"
                       class="form-label fw-semibold">

                    Section

                </label>

                <select name="section_id"
                        id="section_id"
                        class="form-select"
                        required
                        disabled>

                    <option value="">
                        Select Program First
                    </option>

                </select>

                <div class="form-text">
                    Academic year and semester are determined by the selected section.
                </div>

            </div>


            {{-- =================================================
                COURSE
            ================================================== --}}
            <div class="mb-3">

                <label for="course_id"
                       class="form-label fw-semibold">

                    Course

                </label>

                <select name="course_id"
                        id="course_id"
                        class="form-select"
                        required>

                    <option value="">
                        Select Course
                    </option>

                    @foreach($courses as $course)

                        <option value="{{ $course->id }}"
                            {{ old('course_id') == $course->id ? 'selected' : '' }}>

                            {{ $course->course_code }}
                            —
                            {{ $course->course_name }}
                            ({{ $course->credit_hours }} Credit Hours)

                        </option>

                    @endforeach

                </select>

            </div>


{{-- =================================================
    TEACHER
================================================== --}}
<div class="mb-4">

    <label for="teacher_id"
           class="form-label fw-semibold">

        Teacher

    </label>

    <select name="teacher_id"
            id="teacher_id"
            class="form-select"
            required
            disabled>

        <option value="">
            Select Course First
        </option>

    </select>

    <div id="teacherHelp"
         class="form-text">

        Select a course to load assigned teachers.

    </div>

</div>


            {{-- =================================================
                ACTION BUTTONS
            ================================================== --}}
            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('course-offerings.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

                <button type="submit"
                        class="btn btn-primary">

                    Save Course Offering

                </button>

            </div>

        </form>

    </div>

</div>


</div>

{{-- ================================================================
DYNAMIC DEPARTMENT → PROGRAM → SECTION
================================================================= --}}
<script>

document.addEventListener('DOMContentLoaded', function () {
    console.log('COURSE OFFERING SCRIPT LOADED');

    const departmentSelect = document.getElementById('department_id');
    const programSelect = document.getElementById('program_id');
    const sectionSelect = document.getElementById('section_id');
    const courseSelect = document.getElementById('course_id');
    const teacherSelect = document.getElementById('teacher_id');
    const teacherHelp = document.getElementById('teacherHelp');


    /*
    |--------------------------------------------------------------------------
    | Department → Programs
    |--------------------------------------------------------------------------
    */

    departmentSelect.addEventListener('change', function () {

        const departmentId = this.value;

        /*
        |--------------------------------------------------------------------------
        | Reset Program
        |--------------------------------------------------------------------------
        */

        programSelect.innerHTML =
            '<option value="">Loading programs...</option>';

        programSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | Reset Section
        |--------------------------------------------------------------------------
        */

        sectionSelect.innerHTML =
            '<option value="">Select Program First</option>';

        sectionSelect.disabled = true;

        /*
|--------------------------------------------------------------------------
| Reset Course
|--------------------------------------------------------------------------
*/

        courseSelect.value = '';

        /*
        |--------------------------------------------------------------------------
        | Reset Teacher
        |--------------------------------------------------------------------------
        */

        teacherSelect.innerHTML =
            '<option value="">Select Course First</option>';

        teacherSelect.disabled = true;

        teacherHelp.textContent =
            'Select a course to load assigned teachers.';

        /*
        |--------------------------------------------------------------------------
        | No Department Selected
        |--------------------------------------------------------------------------
        */

        if (!departmentId) {

            programSelect.innerHTML =
                '<option value="">Select Department First</option>';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Fetch Programs
        |--------------------------------------------------------------------------
        */

        fetch(
            "{{ url('/course-offerings/departments') }}/"
            + departmentId
            + "/programs"
        )

        .then(response => {

            if (!response.ok) {
                throw new Error('Failed to load programs.');
            }

            return response.json();

        })

        .then(programs => {

            programSelect.innerHTML =
                '<option value="">Select Academic Program</option>';


            /*
            |--------------------------------------------------------------------------
            | No Programs
            |--------------------------------------------------------------------------
            */

            if (programs.length === 0) {

                programSelect.innerHTML =
                    '<option value="">No programs found</option>';

                programSelect.disabled = true;

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Populate Programs
            |--------------------------------------------------------------------------
            */

            programs.forEach(program => {

                const option = document.createElement('option');

                option.value = program.id;

                option.textContent =
                    program.name
                    + ' ('
                    + program.code
                    + ')';

                programSelect.appendChild(option);

            });


            programSelect.disabled = false;

        })

        .catch(error => {

            console.error(error);

            programSelect.innerHTML =
                '<option value="">Unable to load programs</option>';

            programSelect.disabled = true;

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Program → Sections
    |--------------------------------------------------------------------------
    */

    programSelect.addEventListener('change', function () {

        const programId = this.value;


        /*
        |--------------------------------------------------------------------------
        | Reset Section
        |--------------------------------------------------------------------------
        */

        sectionSelect.innerHTML =
            '<option value="">Loading sections...</option>';

        sectionSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | No Program Selected
        |--------------------------------------------------------------------------
        */

        if (!programId) {

            sectionSelect.innerHTML =
                '<option value="">Select Program First</option>';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Fetch Sections
        |--------------------------------------------------------------------------
        */

        fetch(
            "{{ url('/course-offerings/programs') }}/"
            + programId
            + "/sections"
        )

        .then(response => {

            if (!response.ok) {
                throw new Error('Failed to load sections.');
            }

            return response.json();

        })

        .then(sections => {

            sectionSelect.innerHTML =
                '<option value="">Select Section</option>';


            /*
            |--------------------------------------------------------------------------
            | No Sections
            |--------------------------------------------------------------------------
            */

            if (sections.length === 0) {

                sectionSelect.innerHTML =
                    '<option value="">No sections found</option>';

                sectionSelect.disabled = true;

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Populate Sections
            |--------------------------------------------------------------------------
            */

            sections.forEach(section => {

                const option = document.createElement('option');

                option.value = section.id;

                option.textContent =
                    section.name
                    + ' — '
                    + section.academic_year
                    + ' — '
                    + section.semester;

                sectionSelect.appendChild(option);

            });


            sectionSelect.disabled = false;

        })

        .catch(error => {

            console.error(error);

            sectionSelect.innerHTML =
                '<option value="">Unable to load sections</option>';

            sectionSelect.disabled = true;

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Course → Assigned Teachers
    |--------------------------------------------------------------------------
    |
    | Only teachers assigned to the selected course are displayed.
    |
    */

    courseSelect.addEventListener('change', function () {
        console.log('COURSE CHANGE LISTENER FIRED', this.value);

        const courseId = this.value;


        /*
        |--------------------------------------------------------------------------
        | Reset Teacher
        |--------------------------------------------------------------------------
        */

        teacherSelect.innerHTML =
            '<option value="">Loading teachers...</option>';

        teacherSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | No Course Selected
        |--------------------------------------------------------------------------
        */

        if (!courseId) {

            teacherSelect.innerHTML =
                '<option value="">Select Course First</option>';

            teacherSelect.disabled = true;

            teacherHelp.textContent =
                'Select a course to load assigned teachers.';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Loading Message
        |--------------------------------------------------------------------------
        */

        teacherHelp.textContent =
            'Loading teachers assigned to this course...';


        /*
        |--------------------------------------------------------------------------
        | Fetch Assigned Teachers
        |--------------------------------------------------------------------------
        */

const teacherUrl =
    "{{ url('/course-offerings/courses') }}/"
    + courseId
    + "/teachers";

console.log('TEACHER URL:', teacherUrl);

console.log('FETCH STARTING...');

fetch(teacherUrl)

    .then(response => {

        console.log('FETCH RESPONSE STATUS:', response.status);
        console.log('FETCH RESPONSE OK:', response.ok);

        if (!response.ok) {
            throw new Error('Failed to load teachers.');
        }

        return response.json();

    })

    .then(teachers => {

        console.log('TEACHERS RESPONSE:', teachers);
        console.log('TEACHERS COUNT:', teachers.length);

        teacherSelect.innerHTML =
            '<option value="">Select Teacher</option>';

        /*
        |--------------------------------------------------------------------------
        | No Teachers Assigned
        |--------------------------------------------------------------------------
        */

        if (teachers.length === 0) {

            teacherSelect.innerHTML =
                '<option value="">No Teachers Assigned</option>';

            teacherSelect.disabled = true;

            teacherHelp.textContent =
                'No teachers have been assigned to this course yet.';

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Populate Teachers
        |--------------------------------------------------------------------------
        */

        teachers.forEach(teacher => {

            const option = document.createElement('option');

            option.value = teacher.id;

            option.textContent =
                teacher.name
                + ' ('
                + teacher.teacher_id
                + ')';

            teacherSelect.appendChild(option);

            console.log(
                'TEACHER OPTION ADDED:',
                option.value,
                option.textContent
            );

        });

        /*
        |--------------------------------------------------------------------------
        | DOM Debug
        |--------------------------------------------------------------------------
        */

        console.log(
            'TEACHER SELECT ELEMENT:',
            teacherSelect
        );

        console.log(
            'TEACHER SELECT ID:',
            teacherSelect.id
        );

        console.log(
            'TEACHER SELECT OPTIONS:',
            teacherSelect.options.length
        );

        console.log(
            'TEACHER SELECT INNER HTML:',
            teacherSelect.innerHTML
        );

        console.log(
            'TEACHER SELECT DISPLAY:',
            getComputedStyle(teacherSelect).display
        );

        console.log(
            'TEACHER SELECT VISIBILITY:',
            getComputedStyle(teacherSelect).visibility
        );

        console.log(
            'TEACHER SELECT HEIGHT:',
            getComputedStyle(teacherSelect).height
        );

        console.log(
            'TEACHER SELECT DISABLED:',
            teacherSelect.disabled
        );

        /*
        |--------------------------------------------------------------------------
        | Enable Teacher Dropdown
        |--------------------------------------------------------------------------
        */
teacherSelect.disabled = false;

console.log(
    'TEACHER SELECT DISABLED AFTER ENABLE:',
    teacherSelect.disabled
);

console.log(
    'TEACHER SELECT VALUE:',
    teacherSelect.value
);

teacherHelp.textContent =
    teachers.length
    + ' assigned teacher(s) available.';

    })

    .catch(error => {

        console.error(error);

        teacherSelect.innerHTML =
            '<option value="">Unable to load teachers</option>';

        teacherSelect.disabled = true;

        teacherHelp.textContent =
            'An error occurred while loading teachers.';

    });

    });

});

</script>

@endsection
