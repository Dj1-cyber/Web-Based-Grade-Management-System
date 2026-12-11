@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold mb-1">

                <i class="bi bi-mortarboard-fill text-primary me-2"></i>

                Add Program

            </h2>

            <p class="text-muted mb-0">

                Create a new academic program.

            </p>

        </div>


        <a href="{{ route('departments.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Programs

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
        PROGRAM FORM
    ====================================================== --}}

    <form action="{{ route('departments.programs.store', $department) }}"
          method="POST">

        @csrf


        {{-- =================================================
            PROGRAM INFORMATION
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

                        <i class="bi bi-book-fill fs-5"></i>

                    </div>


                    <div>

                        <h5 class="fw-bold mb-1">

                            Program Information

                        </h5>

                        <small class="text-muted">

                            Define the academic program and its department.

                        </small>

                    </div>

                </div>

            </div>


            <div class="card-body p-4">

                <div class="row g-4">


    {{-- SELECTED DEPARTMENT --}}
<div class="alert alert-primary border-0 shadow-sm mb-4">

    <div class="d-flex align-items-center">

        <i class="bi bi-building fs-4 me-3"></i>

        <div>

            <div class="small text-muted">
                Department
            </div>

            <div class="fw-bold fs-5">
                {{ $department->name }}
                @if($department->code)
                    ({{ $department->code }})
                @endif
            </div>

        </div>

    </div>

</div>


                  {{-- =================================================
                        PROGRAM NAME
                    ================================================== --}}

                    <div class="col-md-6">

                        <label
                            for="name"
                            class="form-label fw-semibold">

                            Program Name

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="e.g. Computer Science"
                            required>


                        @error('name')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>



                    {{-- =================================================
                        PROGRAM CODE
                    ================================================== --}}

                    <div class="col-md-6">

                        <label
                            for="code"
                            class="form-label fw-semibold">

                            Program Code

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="text"
                            id="code"
                            name="code"
                            class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code') }}"
                            placeholder="e.g. BSC-CS"
                            required>


                        <small class="text-muted">

                            Program code must be unique.

                        </small>


                        @error('code')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>



                    {{-- =================================================
                        PROGRAM LEVEL
                    ================================================== --}}

                    <div class="col-md-6">

                        <label
                            for="program_level"
                            class="form-label fw-semibold">

                            Program Level

                            <span class="text-danger">*</span>

                        </label>


                        <select
                            id="program_level"
                            name="program_level"
                            class="form-select @error('program_level') is-invalid @enderror"
                            required>

                            <option value="">

                                Select Program Level

                            </option>


                            @foreach ($programLevels as $level)

                                <option
                                    value="{{ $level }}"
                                    {{ old('program_level') == $level ? 'selected' : '' }}>

                                    {{ $level }}

                                </option>

                            @endforeach

                        </select>


                        @error('program_level')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>



                    {{-- =================================================
                        STUDY MODE
                    ================================================== --}}

                    <div class="col-md-6">

                        <label
                            for="study_mode"
                            class="form-label fw-semibold">

                            Study Mode

                            <span class="text-danger">*</span>

                        </label>


                        <select
                            id="study_mode"
                            name="study_mode"
                            class="form-select @error('study_mode') is-invalid @enderror"
                            required>

                            <option value="">

                                Select Study Mode

                            </option>


                            @foreach ($studyModes as $mode)

                                <option
                                    value="{{ $mode }}"
                                    {{ old('study_mode') == $mode ? 'selected' : '' }}>

                                    {{ $mode }}

                                </option>

                            @endforeach

                        </select>


                        @error('study_mode')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>



                    {{-- =================================================
                        DURATION
                    ================================================== --}}

                    <div class="col-md-3">

                        <label
                            for="duration_years"
                            class="form-label fw-semibold">

                            Duration (Years)

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="number"
                            id="duration_years"
                            name="duration_years"
                            class="form-control @error('duration_years') is-invalid @enderror"
                            value="{{ old('duration_years') }}"
                            min="1"
                            max="10"
                            placeholder="e.g. 4"
                            required>


                        @error('duration_years')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>



                    {{-- =================================================
                        TOTAL SEMESTERS
                    ================================================== --}}

                    <div class="col-md-3">

                        <label
                            for="total_semesters"
                            class="form-label fw-semibold">

                            Total Semesters

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="number"
                            id="total_semesters"
                            name="total_semesters"
                            class="form-control @error('total_semesters') is-invalid @enderror"
                            value="{{ old('total_semesters') }}"
                            min="1"
                            max="20"
                            placeholder="e.g. 8"
                            required>


                        @error('total_semesters')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>



                    {{-- =================================================
                        STATUS
                    ================================================== --}}

                    <div class="col-md-6">

                        <label
                            for="status"
                            class="form-label fw-semibold">

                            Status

                            <span class="text-danger">*</span>

                        </label>


                        <select
                            id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                            <option value="Active"
                                {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>

                                Active

                            </option>


                            <option value="Inactive"
                                {{ old('status') == 'Inactive' ? 'selected' : '' }}>

                                Inactive

                            </option>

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



        {{-- =====================================================
            FORM ACTIONS
        ====================================================== --}}

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="d-flex justify-content-end gap-2">

                    <a
                        href="{{ route('departments.programs', $department) }}"
                        class="btn btn-light border">

                        <i class="bi bi-x-circle me-1"></i>

                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary px-4">

                        <i class="bi bi-check-circle-fill me-1"></i>

                        Save Program

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection