
@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h3 class="mb-0">
                        <i class="bi bi-person-circle"></i>
                        My Profile
                    </h3>

                    <small>
                        Manage your personal account information
                    </small>
                </div>

                <div>
                    <a href="{{ route('profile.edit') }}"
                       class="btn btn-light">

                        <i class="bi bi-pencil-square"></i>
                        Edit Profile

                    </a>

                    <a href="{{ route('profile.password.form') }}"
                       class="btn btn-warning">

                        <i class="bi bi-key-fill"></i>
                        Change Password

                    </a>
                </div>

            </div>

        </div>

        <div class="card-body">

            <div class="row">

                {{-- LEFT SIDE --}}
                <div class="col-lg-4 text-center">

                    @if($user->profile_photo)

                        <img
                            src="{{ asset('storage/'.$user->profile_photo) }}"
                            class="rounded-circle shadow border"
                            width="220"
                            height="220"
                            style="object-fit: cover;"
                            alt="Profile Photo">

                    @else

                        <img
                            src="https://ui-avatars.com/api/?background=0D6EFD&color=fff&name={{ urlencode($user->name) }}&size=220"
                            class="rounded-circle shadow border"
                            width="220"
                            height="220"
                            alt="Default Profile Photo">

                    @endif

                    <h4 class="mt-3">
                        {{ $user->name }}
                    </h4>

                    <p class="text-muted">
                        {{ $user->email }}
                    </p>

                    @if($user->isAdmin())

                        <span class="badge bg-danger fs-6">
                            Administrator
                        </span>

                    @elseif($user->isRegistrar())

                        <span class="badge bg-primary fs-6">
                            Registrar
                        </span>

                    @elseif($user->isTeacher())

                        <span class="badge bg-success fs-6">
                            Teacher
                        </span>

                    @else

                        <span class="badge bg-warning text-dark fs-6">
                            Student
                        </span>

                    @endif

                </div>

                {{-- RIGHT SIDE --}}
                <div class="col-lg-8">

                    <table class="table table-bordered align-middle">

                        <tr>
                            <th width="220">
                                Full Name
                            </th>

                            <td>
                                {{ $user->name }}
                            </td>
                        </tr>

                        <tr>
                            <th>Email</th>

                            <td>
                                {{ $user->email }}
                            </td>
                        </tr>

                        <tr>
                            <th>Role</th>

                            <td>
                                {{ ucfirst($user->role) }}
                            </td>
                        </tr>

                        <tr>
                            <th>Account Status</th>

                            <td>
                                <span class="badge bg-success">
                                    Active
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Member Since</th>

                            <td>
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Last Updated</th>

                            <td>
                                {{ $user->updated_at->format('d M Y h:i A') }}
                            </td>
                        </tr>

                        @if($student)

                            <tr>
                                <th>Student ID</th>

                                <td>
                                    {{ $student->student_id }}
                                </td>
                            </tr>

                            <tr>
                                <th>Phone</th>

                                <td>
                                    {{ $student->phone }}
                                </td>
                            </tr>

                        @endif

                        @if($teacher)

                            <tr>
                                <th>Teacher ID</th>

                                <td>
                                    {{ $teacher->teacher_id }}
                                </td>
                            </tr>

                            <tr>
                                <th>Phone</th>

                                <td>
                                    {{ $teacher->phone }}
                                </td>
                            </tr>

                        @endif

                    </table>

                    @if($student)

                        <div class="row">

                            <div class="col-md-6">

                                <div class="card border-success shadow-sm">

                                    <div class="card-body text-center">

                                        <h6 class="text-muted">
                                            Current GPA
                                        </h6>

                                        <h1 class="text-success">
                                            {{ number_format($currentGPA ?? 0, 2) }}
                                        </h1>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="card border-primary shadow-sm">

                                    <div class="card-body text-center">

                                        <h6 class="text-muted">
                                            Overall CGPA
                                        </h6>

                                        <h1 class="text-primary">
                                            {{ number_format($cgpa ?? 0, 2) }}
                                        </h1>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
