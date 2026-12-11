<div class="sidebar-navigation">

    {{-- =====================================================
         DASHBOARD
    ====================================================== --}}

    <div class="nav-section-title">
        Main
    </div>

    <a href="{{ route('dashboard') }}"
       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <i class="bi bi-grid-1x2-fill"></i>

        <span>Dashboard</span>

    </a>


    {{-- =====================================================
         ACADEMIC MANAGEMENT
    ====================================================== --}}

    @if(
        auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar() ||
        auth()->user()->isTeacher()
    )

        <div class="nav-section-title">
            Academic Management
        </div>


        {{-- DEPARTMENTS --}}

        @if(
            auth()->user()->isAdmin() ||
            auth()->user()->isRegistrar()
        )

            <a href="{{ route('departments.index') }}"
               class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">

                <i class="bi bi-building"></i>

                <span>Departments</span>

            </a>

        @endif


        {{-- SECTIONS --}}

        @if(
            auth()->user()->isAdmin() ||
            auth()->user()->isRegistrar()
        )

            <a href="{{ route('sections.index') }}"
               class="sidebar-link {{ request()->routeIs('sections.*') ? 'active' : '' }}">

                <i class="bi bi-collection"></i>

                <span>Sections</span>

            </a>

        @endif


        {{-- COURSES --}}

        <a href="{{ route('courses.index') }}"
           class="sidebar-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">

            <i class="bi bi-book"></i>

            <span>Courses</span>

        </a>


        {{-- COURSE OFFERINGS --}}

        @if(
            auth()->user()->isAdmin() ||
            auth()->user()->isRegistrar()
        )

            <a href="{{ route('course-offerings.index') }}"
               class="sidebar-link {{ request()->routeIs('course-offerings.*') ? 'active' : '' }}">

                <i class="bi bi-journal-bookmark"></i>

                <span>Course Offerings</span>

            </a>

        @endif

    @endif


    {{-- =====================================================
         STUDENT MANAGEMENT
    ====================================================== --}}

    @if(
        auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar()
    )

        <div class="nav-section-title">
            Student Management
        </div>


        {{-- STUDENTS --}}

        <a href="{{ route('students.index') }}"
           class="sidebar-link
           {{
                request()->routeIs('students.index') ||
                request()->routeIs('students.create') ||
                request()->routeIs('students.edit') ||
                request()->routeIs('students.show')
                ? 'active'
                : ''
           }}">

            <i class="bi bi-mortarboard"></i>

            <span>Students</span>

        </a>


        {{-- ENROLLMENT --}}

        <a href="{{ route('students.enrollment') }}"
           class="sidebar-link
           {{
                request()->routeIs('students.enrollment') ||
                request()->routeIs('students.courses')
                ? 'active'
                : ''
           }}">

            <i class="bi bi-person-plus"></i>

            <span>Enrollment</span>

        </a>

    @endif


    {{-- =====================================================
         TEACHER MANAGEMENT
    ====================================================== --}}

    @if(
        auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar()
    )

        <div class="nav-section-title">
            Teacher Management
        </div>


        {{-- TEACHERS --}}

        <a href="{{ route('teachers.index') }}"
           class="sidebar-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">

            <i class="bi bi-person-workspace"></i>

            <span>Teachers</span>

        </a>


        {{-- TEACHER ASSIGNMENT --}}

        @if(auth()->user()->isAdmin())

            <a href="{{ route('teacher.assignment.index') }}"
               class="sidebar-link {{ request()->routeIs('teacher.assignment.*') ? 'active' : '' }}">

                <i class="bi bi-person-lines-fill"></i>

                <span>Teacher Assignment</span>

            </a>

        @endif

    @endif


    {{-- =====================================================
         GRADE MANAGEMENT
    ====================================================== --}}

    @if(
        auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar() ||
        auth()->user()->isTeacher()
    )

        <div class="nav-section-title">
            Grade Management
        </div>


        {{-- GRADES --}}

        <a href="{{ route('grades.index') }}"
           class="sidebar-link
           {{
                request()->routeIs('grades.*') &&
                !request()->routeIs('grades.pending')
                ? 'active'
                : ''
           }}">

            <i class="bi bi-journal-check"></i>

            <span>Grades</span>

        </a>


        {{-- GRADE APPROVAL --}}

        @if(
            auth()->user()->isAdmin() ||
            auth()->user()->isRegistrar()
        )

            <a href="{{ route('grades.pending') }}"
               class="sidebar-link {{ request()->routeIs('grades.pending') ? 'active' : '' }}">

                <i class="bi bi-patch-check"></i>

                <span>Grade Approval</span>

            </a>

        @endif

    @endif


    {{-- =====================================================
         REPORTS
    ====================================================== --}}

    @if(
        auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar()
    )

        <div class="nav-section-title">
            Reports
        </div>


        {{-- STUDENT REPORTS --}}

        <a href="{{ route('reports.students') }}"
           class="sidebar-link {{ request()->routeIs('reports.students*') ? 'active' : '' }}">

            <i class="bi bi-people"></i>

            <span>Student Reports</span>

        </a>


        {{-- TEACHER REPORTS --}}

        <a href="{{ route('reports.teachers') }}"
           class="sidebar-link {{ request()->routeIs('reports.teachers*') ? 'active' : '' }}">

            <i class="bi bi-person-badge"></i>

            <span>Teacher Reports</span>

        </a>


        {{-- COURSE REPORTS --}}

        <a href="{{ route('reports.courses') }}"
           class="sidebar-link {{ request()->routeIs('reports.courses*') ? 'active' : '' }}">

            <i class="bi bi-book-half"></i>

            <span>Course Reports</span>

        </a>


        {{-- GRADE REPORTS --}}

        <a href="{{ route('reports.grades') }}"
           class="sidebar-link {{ request()->routeIs('reports.grades*') ? 'active' : '' }}">

            <i class="bi bi-bar-chart"></i>

            <span>Grade Reports</span>

        </a>

    @endif


    {{-- =====================================================
         STUDENT PERSONAL ACADEMIC MENU
    ====================================================== --}}

    @if(
        auth()->user()->isStudent() &&
        auth()->user()->student
    )

        <div class="nav-section-title">
            My Academic
        </div>


        {{-- MY COURSES --}}

        <a href="{{ route('students.my-courses') }}"
           class="sidebar-link {{ request()->routeIs('students.my-courses') ? 'active' : '' }}">

            <i class="bi bi-book-half"></i>

            <span>My Courses</span>

        </a>


        {{-- MY GPA --}}

        <a href="{{ route('students.gpa', auth()->user()->student) }}"
           class="sidebar-link {{ request()->routeIs('students.gpa') ? 'active' : '' }}">

            <i class="bi bi-calculator"></i>

            <span>My GPA</span>

        </a>


        {{-- MY CGPA --}}

        <a href="{{ route('students.cgpa', auth()->user()->student) }}"
           class="sidebar-link {{ request()->routeIs('students.cgpa') ? 'active' : '' }}">

            <i class="bi bi-graph-up-arrow"></i>

            <span>My CGPA</span>

        </a>


        {{-- MY TRANSCRIPT --}}

        <a href="{{ route('students.transcript', auth()->user()->student) }}"
           class="sidebar-link {{ request()->routeIs('students.transcript') ? 'active' : '' }}">

            <i class="bi bi-file-earmark-text"></i>

            <span>My Transcript</span>

        </a>

    @endif


    {{-- =====================================================
         SIDEBAR FOOTER
    ====================================================== --}}

    <div class="sidebar-footer">

        <div class="sidebar-divider"></div>


        {{-- PROFILE --}}

        <a href="{{ route('profile.index') }}"
           class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">

            <i class="bi bi-person-circle"></i>

            <span>My Profile</span>

        </a>


        {{-- LOGOUT --}}

        <form
            method="POST"
            action="{{ route('logout') }}">

            @csrf

            <button
                type="submit"
                class="sidebar-link sidebar-logout border-0 bg-transparent text-start w-100">

                <i class="bi bi-box-arrow-right"></i>

                <span>Logout</span>

            </button>

        </form>

    </div>

</div>