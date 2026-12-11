@extends('layouts.app')

@section('content')

<div class="container-fluid">

{{-- PAGE HEADER --}}
<div class="mb-4">

    <a href="{{ route('teachers.index') }}"
       class="text-decoration-none">

        <i class="bi bi-arrow-left me-1"></i>
        Back to Teachers

    </a>

    <h2 class="fw-bold mt-3 mb-1">
        Add Teacher
    </h2>

    <p class="text-muted mb-0">
        Create a teacher profile and login account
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
<form action="{{ route('teachers.store') }}"
      method="POST"
      id="teacherForm">

    @csrf


    {{-- =====================================================
         TEACHER INFORMATION
    ====================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 py-3">

            <h5 class="fw-bold mb-1">

                <i class="bi bi-person-badge-fill me-2"></i>

                Teacher Information

            </h5>

            <small class="text-muted">
                Enter the basic information of the teacher.
            </small>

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

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g. Abebe Kebede"
                               required>

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>


                {{-- PHONE --}}
                <div class="col-md-6">

                    <label for="phone"
                           class="form-label fw-semibold">

                        Phone Number

                        <span class="text-danger">*</span>

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-telephone"></i>
                        </span>

                        <input type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="e.g. 0912345678"
                               required>

                        @error('phone')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>


                {{-- EMAIL --}}
                <div class="col-md-8">

                    <label for="email"
                           class="form-label fw-semibold">

                        Email Address

                        <span class="text-muted fw-normal">
                            (Optional)
                        </span>

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="e.g. teacher@rvu.edu">

                        @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    <div class="form-text">

                        If no email is provided, the system will automatically
                        generate an RVU email address.

                    </div>

                </div>


                {{-- TEACHER ID INFORMATION --}}
                <div class="col-md-4">

                    <label class="form-label fw-semibold">

                        Teacher ID

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person-vcard"></i>
                        </span>

                        <input type="text"
                               class="form-control bg-light"
                               value="Generated automatically"
                               readonly>

                    </div>

                    <div class="form-text">

                        Example:
                        <strong>RVU-TCH-7K4P92</strong>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         LOGIN ACCOUNT INFORMATION
    ====================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 py-3">

            <h5 class="fw-bold mb-1">

                <i class="bi bi-shield-lock-fill me-2"></i>

                Login Account

            </h5>

            <small class="text-muted">
                A teacher login account will be created automatically.
            </small>

        </div>


        <div class="card-body p-4">

            <div class="alert alert-info mb-0">

                <div class="d-flex">

                    <i class="bi bi-info-circle-fill me-3 fs-5"></i>

                    <div>

                        <div class="fw-semibold mb-1">
                            Automatic Account Creation
                        </div>

                        <div class="small">

                            After creating the teacher, the system will
                            automatically create a login account with the
                            <strong>Teacher</strong> role.

                            The default password is:

                            <strong>password123</strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         ACTIONS
    ====================================================== --}}

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="{{ route('teachers.index') }}"
           class="btn btn-light border">

            <i class="bi bi-x-circle me-1"></i>

            Cancel

        </a>


        <button type="submit"
                class="btn btn-primary">

            <i class="bi bi-person-plus-fill me-1"></i>

            Create Teacher

        </button>

    </div>


</form>

</div>

@endsection
