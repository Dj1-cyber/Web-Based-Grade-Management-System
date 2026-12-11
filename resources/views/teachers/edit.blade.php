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
        Edit Teacher
    </h2>

    <p class="text-muted mb-0">
        Update the teacher's profile information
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
<form action="{{ route('teachers.update', $teacher->id) }}"
      method="POST"
      id="teacherEditForm">

    @csrf

    @method('PUT')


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
                Update the teacher's basic information.
            </small>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">


                {{-- TEACHER ID --}}
                <div class="col-md-4">

                    <label for="teacher_id"
                           class="form-label fw-semibold">

                        Teacher ID

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person-vcard"></i>
                        </span>

                        <input type="text"
                               id="teacher_id"
                               class="form-control bg-light"
                               value="{{ $teacher->teacher_id }}"
                               readonly>

                    </div>

                    <div class="form-text">

                        Teacher ID is generated automatically and
                        cannot be changed.

                    </div>

                </div>


                {{-- NAME --}}
                <div class="col-md-8">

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
                               value="{{ old('name', $teacher->name) }}"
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
                               value="{{ old('email', $teacher->email) }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="e.g. teacher@rvu.edu">

                        @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    <div class="form-text">

                        Leave blank if the teacher does not have
                        an email address.

                    </div>

                </div>


                {{-- PHONE --}}
                <div class="col-md-4">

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
                               value="{{ old('phone', $teacher->phone) }}"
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

            </div>

        </div>

    </div>


    {{-- =====================================================
         LOGIN ACCOUNT
    ====================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 py-3">

            <h5 class="fw-bold mb-1">

                <i class="bi bi-shield-lock-fill me-2"></i>

                Login Account

            </h5>

            <small class="text-muted">
                Teacher login information is linked automatically.
            </small>

        </div>


        <div class="card-body p-4">

            <div class="alert alert-light border mb-0">

                <div class="d-flex align-items-start">

                    <i class="bi bi-info-circle-fill text-primary me-3 fs-5"></i>

                    <div>

                        <div class="fw-semibold mb-1">
                            Login Account
                        </div>

                        <div class="small text-muted">

                            The teacher's login account uses the same
                            email address shown above.

                            Updating the email here will also update
                            the associated login account.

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

            <i class="bi bi-check-circle me-1"></i>

            Update Teacher

        </button>

    </div>


</form>


</div>

@endsection
