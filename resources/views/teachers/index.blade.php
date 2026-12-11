@extends('layouts.app')

@section('content')

<div class="container-fluid">

{{-- =========================================================
PAGE HEADER
========================================================== --}}

<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

<div>

    <h2 class="fw-bold mb-1">

        <i class="bi bi-person-badge-fill me-2"></i>

        Teacher Management

    </h2>

    <p class="text-muted mb-0">

        Manage teachers, profiles and login accounts.

    </p>

</div>


<a href="{{ route('teachers.create') }}"
   class="btn btn-primary">

    <i class="bi bi-person-plus-fill me-1"></i>

    Add Teacher

</a>

</div>

{{-- =========================================================
DASHBOARD BUTTON
========================================================== --}}

<div class="mb-4">

<a href="{{ route('dashboard') }}"
   class="btn btn-light border">

    <i class="bi bi-arrow-left me-1"></i>

    Dashboard

</a>

</div>

{{-- =========================================================
SUCCESS MESSAGE
========================================================== --}}

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show"
     role="alert">

    <i class="bi bi-check-circle-fill me-2"></i>

    {{ session('success') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>

</div>

@endif

{{-- =========================================================
ERROR MESSAGE
========================================================== --}}

@if(session('error'))

<div class="alert alert-danger alert-dismissible fade show"
     role="alert">

    <i class="bi bi-exclamation-triangle-fill me-2"></i>

    {{ session('error') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>

</div>

@endif

{{-- =========================================================
RESET PASSWORD CREDENTIALS
========================================================== --}}

@if(session('reset_credentials'))

<div class="alert alert-warning border-warning shadow-sm">

    <div class="d-flex align-items-start">

        <i class="bi bi-shield-lock-fill fs-3 me-3"></i>

        <div class="flex-grow-1">

            <h5 class="fw-bold mb-2">

                Teacher Password Reset Successfully

            </h5>

            <p class="mb-2">

                The teacher's temporary login credentials are:

            </p>

            <div class="bg-white border rounded p-3">

                <div class="mb-2">

                    <strong>Teacher ID:</strong>

                    <span class="ms-2">

                        {{ session('reset_credentials.teacher_id') }}

                    </span>

                </div>

                <div class="mb-2">

                    <strong>Name:</strong>

                    <span class="ms-2">

                        {{ session('reset_credentials.name') }}

                    </span>

                </div>

                <div class="mb-2">

                    <strong>Login Email:</strong>

                    <span class="ms-2">

                        {{ session('reset_credentials.email') }}

                    </span>

                </div>

                <div>

                    <strong>Temporary Password:</strong>

                    <span class="ms-2 fw-bold text-danger">

                        {{ session('reset_credentials.password') }}

                    </span>

                </div>

            </div>

            <div class="alert alert-info mt-3 mb-0">

                <i class="bi bi-info-circle-fill me-1"></i>

                Give these temporary credentials to the teacher.

                The teacher must change the password after login.

            </div>

        </div>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

</div>

@endif


{{-- =========================================================
SEARCH
========================================================== --}}

<div class="card border-0 shadow-sm mb-4">

<div class="card-body p-3">

    <form method="GET"
          action="{{ route('teachers.index') }}">

        <div class="row g-2">

            <div class="col-md-10">

                <div class="input-group">

                    <span class="input-group-text bg-white">

                        <i class="bi bi-search"></i>

                    </span>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search Teacher ID, Name, Email or Phone..."
                           value="{{ request('search') }}">

                </div>

            </div>


            <div class="col-md-2 d-flex gap-2">

                <button type="submit"
                        class="btn btn-primary flex-fill">

                    <i class="bi bi-search me-1"></i>

                    Search

                </button>

                <a href="{{ route('teachers.index') }}"
                   class="btn btn-light border">

                    <i class="bi bi-arrow-counterclockwise"></i>

                </a>

            </div>

        </div>

    </form>

</div>

</div>

{{-- =========================================================
TEACHER TABLE
========================================================== --}}

<div class="card border-0 shadow-sm">

<div class="card-header bg-white border-0 py-3">

    <div class="d-flex justify-content-between
                align-items-center">

        <div>

            <h5 class="fw-bold mb-1">

                <i class="bi bi-people-fill me-2"></i>

                Teacher List

            </h5>

            <small class="text-muted">

                {{ $teachers->total() }}
                teacher(s) registered

            </small>

        </div>

    </div>

</div>


<div class="card-body p-0">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th class="px-3">
                        #
                    </th>

                    <th>
                        Teacher ID
                    </th>

                    <th>
                        Name
                    </th>

                    <th>
                        Email
                    </th>

                    <th>
                        Phone
                    </th>

                    <th class="text-center"
                        style="width: 220px;">

                        Actions

                    </th>

                </tr>

            </thead>


            <tbody>

            @forelse($teachers as $teacher)

                <tr>

                    {{-- NUMBER --}}

                    <td class="px-3 text-muted">

                        {{ $teachers->firstItem() + $loop->index }}

                    </td>


                    {{-- TEACHER ID --}}

                    <td>

                        <span class="badge bg-primary-subtle
                                     text-primary border">

                            <i class="bi bi-person-vcard me-1"></i>

                            {{ $teacher->teacher_id }}

                        </span>

                    </td>


                    {{-- NAME --}}

                    <td>

                        <div class="d-flex align-items-center">

                            <div class="bg-light rounded-circle
                                        d-flex align-items-center
                                        justify-content-center
                                        me-2"
                                 style="width:40px;height:40px;">

                                <i class="bi bi-person-fill
                                          text-primary">
                                </i>

                            </div>

                            <div>

                                <div class="fw-semibold">

                                    {{ $teacher->name }}

                                </div>

                            </div>

                        </div>

                    </td>


                    {{-- EMAIL --}}

                    <td>

                        @if($teacher->email)

                            <span>

                                <i class="bi bi-envelope me-1
                                          text-muted"></i>

                                {{ $teacher->email }}

                            </span>

                        @else

                            <span class="text-muted">

                                No email

                            </span>

                        @endif

                    </td>


                    {{-- PHONE --}}

                    <td>

                        <i class="bi bi-telephone me-1
                                  text-muted"></i>

                        {{ $teacher->phone }}

                    </td>


                    {{-- ACTIONS --}}

                    <td class="text-center">

                        <div class="d-inline-flex gap-1">

                            {{-- VIEW COURSES --}}
                            <a href="{{ route('teachers.courses', $teacher->id) }}"
                               class="btn btn-sm btn-info text-white"
                               title="View Assigned Courses">

                                <i class="bi bi-book-half"></i>
                                View Courses

                            </a>


                            {{-- EDIT --}}

                            <a href="{{ route(
                                    'teachers.edit',
                                    $teacher->id
                                ) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Edit Teacher">

                                <i class="bi bi-pencil-square"></i>

                            </a>


                            {{-- =================================================
                                 RESET PASSWORD
                            ================================================== --}}

                            @if(auth()->user()->isAdmin())

                                <form
                                    action="{{ route(
                                        'teachers.reset-password',
                                        $teacher->id
                                    ) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Reset Password"
                                        onclick="return confirm(
                                            'Reset this teacher\\'s password to the default password?'
                                        )">

                                        <i class="bi bi-key-fill"></i>

                                    </button>

                                </form>

                            @endif


                            {{-- DELETE --}}

                            <form
                                action="{{ route(
                                    'teachers.destroy',
                                    $teacher->id
                                ) }}"
                                method="POST"
                                class="d-inline">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete Teacher"
                                        onclick="return confirm(
                                            'Are you sure you want to delete this teacher and their login account?'
                                        )">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6"
                        class="text-center py-5">

                        <div class="text-muted">

                            <i class="bi bi-person-x fs-1
                                      d-block mb-3"></i>

                            <h6 class="fw-semibold">

                                No Teachers Found

                            </h6>

                            <p class="mb-3">

                                No teacher records match your search.

                            </p>

                            <a href="{{ route('teachers.create') }}"
                               class="btn btn-primary btn-sm">

                                <i class="bi bi-person-plus-fill
                                          me-1"></i>

                                Add Teacher

                            </a>

                        </div>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</div>

{{-- =========================================================
PAGINATION
========================================================== --}}

@if($teachers->hasPages())

<div class="d-flex justify-content-between
            align-items-center mt-4">

    <div class="text-muted small">

        Showing
        <strong>{{ $teachers->firstItem() }}</strong>
        to
        <strong>{{ $teachers->lastItem() }}</strong>
        of
        <strong>{{ $teachers->total() }}</strong>
        teachers

    </div>

    <div>

        {{ $teachers->links() }}

    </div>

</div>

@endif

</div>

@endsection
