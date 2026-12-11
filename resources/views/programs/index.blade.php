@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold text-primary mb-1">

                <i class="bi bi-mortarboard-fill me-2"></i>

                Program Management

            </h2>

            <p class="text-muted mb-0">

                Manage academic programs offered by each department.

            </p>

        </div>


        <div class="d-flex gap-2">

            <a href="{{ route('dashboard') }}"
               class="btn btn-dark">

                <i class="bi bi-house-door-fill me-1"></i>

                Dashboard

            </a>


            <a href="{{ route('departments.programs.create', $department) }}"
               class="btn btn-primary">

                <i class="bi bi-plus-circle-fill me-1"></i>

                Add Program

            </a>

        </div>

    </div>


    {{-- =====================================================
        SUCCESS MESSAGE
    ====================================================== --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm"
             role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- =====================================================
        ERROR MESSAGE
    ====================================================== --}}

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm"
             role="alert">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- =====================================================
        SEARCH
    ====================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('departments.programs', $department) }}">

                <div class="row g-2 align-items-center">

                    <div class="col-md-8">

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="bi bi-search"></i>

                            </span>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Search by program name, code, level or study mode">

                        </div>

                    </div>


                    <div class="col-md-2">

                        <button
                            type="submit"
                            class="btn btn-success w-100">

                            <i class="bi bi-search me-1"></i>

                            Search

                        </button>

                    </div>


                    <div class="col-md-2">

                        <a href="{{ route('departments.programs', $department) }}"
                           class="btn btn-secondary w-100">

                            <i class="bi bi-arrow-clockwise me-1"></i>

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- =====================================================
        PROGRAM TABLE
    ====================================================== --}}

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-list-ul me-2"></i>

                        Academic Programs

                    </h5>

                </div>


                <span class="badge bg-primary">

                    {{ $programs->total() }} Programs

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">#</th>

                            <th>Department</th>

                            <th>Program</th>

                            <th>Code</th>

                            <th>Level</th>

                            <th>Study Mode</th>

                            <th>Duration</th>

                            <th>Semesters</th>

                            <th>Status</th>

                            <th width="180">Actions</th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($programs as $program)

                        <tr>

                            <td>

                                {{ $programs->firstItem() + $loop->index }}

                            </td>


                            {{-- Department --}}

                            <td>

                                <div class="fw-semibold">

                                    {{ $program->department->name ?? 'N/A' }}

                                </div>

                                <small class="text-muted">

                                    {{ $program->department->code ?? '' }}

                                </small>

                            </td>


                            {{-- Program Name --}}

                            <td>

                                <strong>

                                    {{ $program->name }}

                                </strong>

                            </td>


                            {{-- Code --}}

                            <td>

                                <span class="badge bg-secondary">

                                    {{ $program->code }}

                                </span>

                            </td>


                            {{-- Program Level --}}

                            <td>

                                @if($program->program_level === 'Degree')

                                    <span class="badge bg-primary">

                                        Degree

                                    </span>

                                @elseif($program->program_level === 'Diploma')

                                    <span class="badge bg-info text-dark">

                                        Diploma

                                    </span>

                                @elseif($program->program_level === 'Masters')

                                    <span class="badge bg-warning text-dark">

                                        Masters

                                    </span>

                                @else

                                    <span class="badge bg-dark">

                                        PhD

                                    </span>

                                @endif

                            </td>


                            {{-- Study Mode --}}

                            <td>

                                @if($program->study_mode === 'Regular')

                                    <span class="badge bg-success">

                                        Regular

                                    </span>

                                @elseif($program->study_mode === 'Weekend')

                                    <span class="badge bg-warning text-dark">

                                        Weekend

                                    </span>

                                @else

                                    <span class="badge bg-info text-dark">

                                        Distance

                                    </span>

                                @endif

                            </td>


                            {{-- Duration --}}

                            <td>

                                {{ $program->duration_years }}

                                {{ $program->duration_years == 1 ? 'Year' : 'Years' }}

                            </td>


                            {{-- Semesters --}}

                            <td>

                                {{ $program->total_semesters }}

                            </td>


                            {{-- Status --}}

                            <td>

                                @if($program->status === 'Active')

                                    <span class="badge bg-success">

                                        Active

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        Inactive

                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}

                            <td>

                                <div class="d-flex gap-1">

                                    <a
                                        href="{{ route('departments.programs.edit', [$department, $program]) }}"
                                        class="btn btn-sm btn-primary">

                                        <i class="bi bi-pencil-square"></i>

                                        Edit

                                    </a>


                                    <form
                                        action="{{ route('departments.programs.destroy', [$department, $program]) }}"
                                        method="POST"
                                        class="d-inline">

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this program?')">

                                            <i class="bi bi-trash"></i>

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="10"
                                class="text-center py-5">

                                <div class="text-muted">

                                    <i class="bi bi-mortarboard fs-1 d-block mb-2"></i>

                                    <h6 class="fw-semibold">

                                        No programs found.

                                    </h6>

                                    <small>

                                        Create a program to get started.

                                    </small>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- =====================================================
            PAGINATION
        ====================================================== --}}

        @if($programs->hasPages())

            <div class="card-footer bg-white border-0">

                {{ $programs->withQueryString()->links() }}

            </div>

        @endif

    </div>

</div>

@endsection