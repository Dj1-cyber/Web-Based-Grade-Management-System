@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- ============================================================
        HEADER
    ============================================================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold text-primary mb-1">
                Section Management
            </h2>

            <p class="text-muted mb-0">
                Manage academic sections by department, program,
                academic year, and semester.
            </p>
        </div>

        <div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary me-2">
                Dashboard
            </a>

            <a href="{{ route('sections.create') }}"
               class="btn btn-primary">
                + Add Section
            </a>

        </div>

    </div>


    {{-- ============================================================
        SUCCESS MESSAGE
    ============================================================= --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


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
        SECTION TABLE
    ============================================================= --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <strong>
                    Section List
                </strong>

                <span class="badge bg-light text-primary">
                    {{ $sections->count() }} Sections
                </span>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th style="width: 70px;">
                                ID
                            </th>

                            <th>
                                Department
                            </th>

                            <th>
                                Program
                            </th>

                            <th>
                                Section
                            </th>

                            <th>
                                Academic Year
                            </th>

                            <th>
                                Semester
                            </th>

                            <th style="width: 150px;">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($sections as $section)

                        <tr>

                            {{-- ID --}}
                            <td>
                                {{ $section->id }}
                            </td>


                            {{-- Department --}}
                            <td>

                                @if($section->department)

                                    <div class="fw-semibold">
                                        {{ $section->department->name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $section->department->code }}
                                    </small>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- Program --}}
                            <td>

                                @if($section->program)

                                    <div class="fw-semibold">
                                        {{ $section->program->name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $section->program->code }}
                                    </small>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- Section --}}
                            <td>

                                <span class="badge bg-dark">
                                    {{ $section->name }}
                                </span>

                            </td>


                            {{-- Academic Year --}}
                            <td>

                                <span class="badge bg-secondary">
                                    {{ $section->academic_year }}
                                </span>

                            </td>


                            {{-- Semester --}}
                            <td>

                                <span class="badge bg-info text-dark">
                                    {{ $section->semester }}
                                </span>

                            </td>


                            {{-- Actions --}}
                            <td>

                                <a href="{{ route('sections.edit', $section->id) }}"
                                   class="btn btn-sm btn-warning">

                                    Edit

                                </a>


                                <form action="{{ route('sections.destroy', $section->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this section?');">

                                    @csrf

                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center text-muted py-4">

                                <div class="mb-2">
                                    No Sections Found
                                </div>

                                <a href="{{ route('sections.create') }}"
                                   class="btn btn-sm btn-primary">

                                    + Add First Section

                                </a>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection