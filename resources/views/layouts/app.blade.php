<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'RVU Grade Management System') }}</title>


    {{-- =====================================================
         BOOTSTRAP
    ====================================================== --}}

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    {{-- =====================================================
         BOOTSTRAP ICONS
    ====================================================== --}}

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">


    {{-- =====================================================
         GOOGLE FONT
    ====================================================== --}}

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">


    {{-- =====================================================
         EXISTING DASHBOARD CSS
    ====================================================== --}}

    <link
        rel="stylesheet"
        href="{{ asset('css/dashboard.css') }}">


    {{-- =====================================================
         VITE
    ====================================================== --}}

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])


<style>

/* =========================================================
   ROOT / GLOBAL
========================================================= */

:root {

    --rvu-primary: #2563eb;
    --rvu-primary-dark: #1d4ed8;

    --rvu-bg: #f5f7fb;
    --rvu-sidebar: #111827;
    --rvu-card: #ffffff;

    --rvu-text: #111827;
    --rvu-muted: #6b7280;

    --rvu-border: #e5e7eb;

    --rvu-sidebar-width: 270px;
    --rvu-topbar-height: 74px;

}


* {

    margin: 0;
    padding: 0;

    box-sizing: border-box;

}


html,
body {

    width: 100%;
    min-height: 100%;

}


body {

    background: var(--rvu-bg);

    color: var(--rvu-text);

    font-family: 'Inter', 'Poppins', sans-serif;

    overflow-x: hidden;

}


/* =========================================================
   PAGE WRAPPER
========================================================= */

.app-wrapper {

    min-height: 100vh;

    width: 100%;

}


/* =========================================================
   SIDEBAR
========================================================= */

.sidebar {

    position: fixed;

    top: 0;
    left: 0;

    width: var(--rvu-sidebar-width);

    height: 100vh;

    background: var(--rvu-sidebar);

    border-right: 1px solid #1f2937;

    z-index: 1050;

    display: flex;

    flex-direction: column;

    overflow: hidden;

    transition:
        transform .3s ease,
        box-shadow .3s ease;

}


/* =========================================================
   SIDEBAR BRAND
========================================================= */

.sidebar-header {

    height: var(--rvu-topbar-height);

    min-height: var(--rvu-topbar-height);

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 0 22px;

    border-bottom: 1px solid #1f2937;

    text-align: left;

}


.sidebar-logo {

    width: 42px;

    height: 42px;

    flex-shrink: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #1d4ed8;

    color: #ffffff;

    border-radius: 12px;

    font-size: 21px;
}


.sidebar-brand {

    min-width: 0;

}


.sidebar-brand h4 {

    margin: 0;

    font-size: 17px;

    font-weight: 800;

    color: #ffffff;

    line-height: 1.2;

}


.sidebar-brand small {

    display: block;

    margin-top: 3px;

    color: #9ca3af;

    font-size: 10px;

    font-weight: 500;

    white-space: nowrap;

}


/* =========================================================
   SIDEBAR NAVIGATION AREA
========================================================= */

.sidebar-nav-wrapper {

    flex: 1;

    min-height: 0;

    overflow-y: auto;

    overflow-x: hidden;

    padding: 18px 12px 22px;

    scrollbar-width: thin;

    scrollbar-color: #374151 transparent;

}


.sidebar-nav-wrapper::-webkit-scrollbar {

    width: 5px;

}


.sidebar-nav-wrapper::-webkit-scrollbar-track {

    background: transparent;

}


.sidebar-nav-wrapper::-webkit-scrollbar-thumb {

    background: #374151;

    border-radius: 10px;

}

.sidebar-nav-wrapper::-webkit-scrollbar-thumb:hover {

    background: #4b5563;

}


.sidebar-nav-wrapper::-webkit-scrollbar-thumb:hover {

    background: #9ca3af;

}


/* =========================================================
   IMPORTANT:
   Existing layouts.navigation controls the actual menus.
   These styles preserve existing links while modernizing them.
========================================================= */

.sidebar-link {

    display: flex;

    align-items: center;

    gap: 11px;

    width: 100%;

    color: #d1d5db;

    text-decoration: none;

    padding: 10px 13px;

    margin: 3px 0;

    border-radius: 9px;

    font-size: 13px;

    font-weight: 500;

    transition:
        background .2s ease,
        color .2s ease,
        transform .2s ease;

    white-space: nowrap;

}

.sidebar-link:hover {

    background: #1f2937;

    color: #ffffff;

}


.sidebar-link.active {

    background: #eff6ff;

    color: var(--rvu-primary);

    font-weight: 600;

}


.sidebar-link i {

    font-size: 17px;

    width: 21px;

    text-align: center;

    flex-shrink: 0;

}


/* =========================================================
   NAVIGATION SECTION TITLES
   Supports common heading styles if navigation.blade.php
   already contains them.
========================================================= */

.sidebar .nav-section-title,
.sidebar .menu-title,
.sidebar .section-title {

    display: block;

    padding: 15px 13px 7px;

    color: #9ca3af;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: .08em;

    text-transform: uppercase;

}


/* =========================================================
   MAIN CONTENT
========================================================= */

.content {

    margin-left: var(--rvu-sidebar-width);

    width: calc(100% - var(--rvu-sidebar-width));

    min-height: 100vh;

    background: var(--rvu-bg);

}


/* =========================================================
   TOPBAR
========================================================= */

.topbar {

    height: var(--rvu-topbar-height);

    min-height: var(--rvu-topbar-height);

    width: 100%;

    background: rgba(255,255,255,.96);

    border-bottom: 1px solid var(--rvu-border);

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 30px;

    position: sticky;

    top: 0;

    z-index: 900;

}


/* =========================================================
   TOPBAR LEFT
========================================================= */

.topbar-left {

    display: flex;

    align-items: center;

    gap: 14px;

    min-width: 0;

}


.mobile-menu-button {

    display: none;

    width: 40px;

    height: 40px;

    border: 1px solid var(--rvu-border);

    background: #fff;

    color: #374151;

    border-radius: 10px;

    align-items: center;

    justify-content: center;

    font-size: 19px;

}


.page-brand {

    min-width: 0;

}


.page-brand h5 {

    margin: 0;

    color: #111827;

    font-size: 15px;

    font-weight: 700;

    line-height: 1.3;

}


.page-brand small {

    display: block;

    margin-top: 2px;

    color: #9ca3af;

    font-size: 11px;

}


/* =========================================================
   TOPBAR RIGHT
========================================================= */

.topbar-right {

    display: flex;

    align-items: center;

    gap: 14px;

}


/* =========================================================
   USER BUTTON
========================================================= */

.user-button {

    border: 1px solid transparent;

    background: transparent;

    padding: 5px 8px;

    border-radius: 12px;

    display: flex;

    align-items: center;

    gap: 10px;

    transition: .2s ease;

}


.user-button:hover,
.user-button:focus {

    background: #f8fafc;

    border-color: var(--rvu-border);

}


.user-button::after {

    margin-left: 3px;

    color: #9ca3af;

}


.user-button img {

    width: 40px;

    height: 40px;

    border-radius: 50%;

    object-fit: cover;

    border: 2px solid #dbeafe;

}


.user-info {

    text-align: left;

}


.user-name {

    color: #111827;

    font-size: 13px;

    font-weight: 600;

    line-height: 1.3;

}


.user-role {

    color: #9ca3af;

    font-size: 10px;

    margin-top: 2px;

}


/* =========================================================
   DROPDOWN
========================================================= */

.dropdown-menu {

    border: 1px solid var(--rvu-border);

    border-radius: 14px;

    box-shadow:
        0 12px 30px rgba(15,23,42,.10);

    min-width: 260px;

    padding: 8px;

}


.profile-header {

    text-align: center;

    padding: 16px 12px;

}


.profile-header img {

    width: 76px;

    height: 76px;

    object-fit: cover;

    border-radius: 50%;

    border: 3px solid #dbeafe;

}


.profile-header h6 {

    margin-top: 9px;

    margin-bottom: 2px;

    color: #111827;

    font-size: 14px;

    font-weight: 700;

}


.profile-header small {

    color: #9ca3af;

    font-size: 11px;

}


.profile-header .badge {

    font-size: 10px;

    font-weight: 600;

    padding: 6px 10px;

    border-radius: 20px;

}


.dropdown-divider {

    border-color: #f1f5f9;

}


.dropdown-item {

    border-radius: 9px;

    padding: 9px 12px;

    color: #4b5563;

    font-size: 13px;

    font-weight: 500;

}


.dropdown-item i {

    width: 20px;

}


.dropdown-item:hover {

    background: #f8fafc;

    color: var(--rvu-primary);

}


.dropdown-item.text-danger:hover {

    background: #fef2f2;

    color: #dc2626;

}


/* =========================================================
   PAGE CONTENT
========================================================= */

.page-content {

    width: 100%;

    padding: 28px 30px 35px;

}


/* =========================================================
   MOBILE SIDEBAR OVERLAY
========================================================= */

.sidebar-overlay {

    display: none;

    position: fixed;

    inset: 0;

    background: rgba(15,23,42,.40);

    z-index: 1040;

}


.sidebar-overlay.show {

    display: block;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 992px) {

    .sidebar {

        transform: translateX(-100%);

        box-shadow:
            12px 0 35px rgba(15,23,42,.12);

    }


    .sidebar.show {

        transform: translateX(0);

    }


    .content {

        margin-left: 0;

        width: 100%;

    }


    .mobile-menu-button {

        display: flex;

    }


    .topbar {

        padding: 0 20px;

    }


    .page-content {

        padding: 22px 20px 30px;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 576px) {

    .topbar {

        height: 68px;

        min-height: 68px;

        padding: 0 14px;

    }


    .page-brand h5 {

        font-size: 13px;

    }


    .page-brand small {

        font-size: 9px;

    }


    .user-info {

        display: none;

    }


    .user-button {

        padding: 3px;

    }


    .user-button::after {

        display: none;

    }


    .user-button img {

        width: 37px;

        height: 37px;

    }


    .page-content {

        padding: 18px 14px 25px;

    }


    .dropdown-menu {

        min-width: 235px;

    }

}


/* =========================================================
   GENERAL CARD MODERNIZATION
   Does not change functionality.
========================================================= */

.card {

    border: 1px solid var(--rvu-border);

    border-radius: 14px;

    box-shadow:
        0 2px 8px rgba(15,23,42,.025);

}


.card-header {

    background: transparent;

    border-bottom: 1px solid #f1f5f9;

}


/* =========================================================
   BUTTON MODERNIZATION
========================================================= */

.btn {

    border-radius: 9px;

}


.btn-primary {

    background: var(--rvu-primary);

    border-color: var(--rvu-primary);

}


.btn-primary:hover {

    background: var(--rvu-primary-dark);

    border-color: var(--rvu-primary-dark);

}


/* =========================================================
   FORM CONTROLS
========================================================= */

.form-control,
.form-select {

    border-radius: 9px;

    border-color: #dfe3ea;

}


.form-control:focus,
.form-select:focus {

    border-color: #93c5fd;

    box-shadow: 0 0 0 .2rem rgba(37,99,235,.10);

}


/* =========================================================
   TABLE
========================================================= */

.table {

    vertical-align: middle;

}


.table thead th {

    color: #6b7280;

    font-size: 12px;

    font-weight: 600;

    border-bottom-color: #e5e7eb;

}


.table tbody td {

    font-size: 13px;

    color: #374151;

}


/* =========================================================
   SCROLL / WIDTH PROTECTION
========================================================= */

img,
svg,
canvas {

    max-width: 100%;

}


table {

    max-width: 100%;

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .sidebar,
    .topbar {

        display: none !important;

    }


    .content {

        margin-left: 0 !important;

        width: 100% !important;

    }


    .page-content {

        padding: 0 !important;

    }

}

</style>

</head>


<body>


<div class="app-wrapper">


    {{-- =====================================================
         MOBILE SIDEBAR OVERLAY
    ====================================================== --}}

    <div
        class="sidebar-overlay"
        id="sidebarOverlay">
    </div>


    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

    <aside
        class="sidebar"
        id="appSidebar">


        {{-- =================================================
             SIDEBAR BRAND
        ================================================== --}}

        <div class="sidebar-header">


            <div class="sidebar-logo">

                <i class="bi bi-mortarboard-fill"></i>

            </div>


            <div class="sidebar-brand">

                <h4>
                    RVU
                </h4>

                <small>
                    Grade Management System
                </small>

            </div>

        </div>


        {{-- =================================================
             EXISTING NAVIGATION

             IMPORTANT:
             Role-based menu, active menu and routes are
             still controlled by layouts.navigation.
        ================================================== --}}

        <div class="sidebar-nav-wrapper">

            @include('layouts.navigation')

        </div>


    </aside>


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main class="content">


        {{-- =================================================
             TOPBAR
        ================================================== --}}

        <header class="topbar">


            {{-- =============================================
                 TOPBAR LEFT
            ============================================== --}}

            <div class="topbar-left">


                <button
                    type="button"
                    class="mobile-menu-button"
                    id="mobileMenuButton"
                    aria-label="Open navigation">

                    <i class="bi bi-list"></i>

                </button>


                <div class="page-brand">

                    <h5>
                        Rift Valley University
                    </h5>

                    <small>
                        Grade Management System
                    </small>

                </div>


            </div>


            {{-- =============================================
                 TOPBAR RIGHT
            ============================================== --}}

            <div class="topbar-right">


                {{-- =========================================
                     USER DROPDOWN
                ========================================== --}}

                <div class="dropdown">


                    <button
                        class="user-button dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">


                        {{-- =================================
                             PROFILE PHOTO
                        ================================== --}}

                        @if(auth()->user()->profile_photo)

                            <img
                                src="{{ asset('storage/'.auth()->user()->profile_photo) }}"
                                alt="Profile Photo">

                        @else

                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=eff6ff&color=2563eb"
                                alt="Profile Photo">

                        @endif


                        {{-- =================================
                             USER INFORMATION
                        ================================== --}}

                        <div class="user-info">


                            <div class="user-name">

                                {{ auth()->user()->name }}

                            </div>


                            <div class="user-role">

                                {{ ucfirst(auth()->user()->role) }}

                            </div>


                        </div>


                    </button>


                    {{-- =====================================
                         DROPDOWN MENU
                    ====================================== --}}

                    <ul class="dropdown-menu dropdown-menu-end">


                        {{-- =================================
                             PROFILE HEADER
                        ================================== --}}

                        <li>

                            <div class="profile-header">


                                @if(auth()->user()->profile_photo)

                                    <img
                                        src="{{ asset('storage/'.auth()->user()->profile_photo) }}"
                                        alt="Profile Photo">

                                @else

                                    <img
                                        src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=eff6ff&color=2563eb"
                                        alt="Profile Photo">

                                @endif


                                <h6>

                                    {{ auth()->user()->name }}

                                </h6>


                                <small>

                                    {{ auth()->user()->email }}

                                </small>


                                <br>


                                <span class="badge bg-primary mt-2">

                                    {{ ucfirst(auth()->user()->role) }}

                                </span>


                            </div>

                        </li>


                        <li>

                            <hr class="dropdown-divider">

                        </li>


                        {{-- =================================
                             MY PROFILE
                        ================================== --}}

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('profile.index') }}">

                                <i class="bi bi-person-circle me-2"></i>

                                My Profile

                            </a>

                        </li>


                        {{-- =================================
                             EDIT PROFILE
                        ================================== --}}

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('profile.edit') }}">

                                <i class="bi bi-pencil-square me-2"></i>

                                Edit Profile

                            </a>

                        </li>


                        {{-- =================================
                             CHANGE PASSWORD
                        ================================== --}}

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('profile.password.form') }}">

                                <i class="bi bi-key-fill me-2"></i>

                                Change Password

                            </a>

                        </li>


                        <li>

                            <hr class="dropdown-divider">

                        </li>


                        {{-- =================================
                             LOGOUT
                        ================================== --}}

                        <li>

                            <form
                                method="POST"
                                action="{{ route('logout') }}">


                                @csrf


                                <button
                                    class="dropdown-item text-danger"
                                    type="submit">

                                    <i class="bi bi-box-arrow-right me-2"></i>

                                    Logout

                                </button>


                            </form>

                        </li>


                    </ul>


                </div>


            </div>


        </header>


        {{-- =================================================
             PAGE CONTENT
        ================================================== --}}

        <section class="page-content">

            @yield('content')

        </section>


    </main>


</div>



{{-- ========================================================
     BOOTSTRAP JAVASCRIPT
========================================================= --}}

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>



{{-- ========================================================
     CHART.JS
========================================================= --}}

<script
    src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0">
</script>



{{-- ========================================================
     CHART.JS DATA LABELS
========================================================= --}}

<script
    src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels">
</script>



{{-- ========================================================
     MOBILE SIDEBAR SCRIPT
========================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('appSidebar');

    const overlay = document.getElementById('sidebarOverlay');

    const menuButton = document.getElementById('mobileMenuButton');


    if (!sidebar || !overlay || !menuButton) {
        return;
    }


    function openSidebar() {

        sidebar.classList.add('show');

        overlay.classList.add('show');

        document.body.style.overflow = 'hidden';

    }


    function closeSidebar() {

        sidebar.classList.remove('show');

        overlay.classList.remove('show');

        document.body.style.overflow = '';

    }


    menuButton.addEventListener('click', function () {

        openSidebar();

    });


    overlay.addEventListener('click', function () {

        closeSidebar();

    });


    /*
     * Mobile irratti menu tokko filatnaan
     * sidebar ofumaan cufama.
     *
     * Existing navigation functionality hin jijjiiru.
     */

    sidebar.addEventListener('click', function (event) {

        const link = event.target.closest('a');

        if (!link) {
            return;
        }

        if (window.innerWidth <= 992) {

            closeSidebar();

        }

    });


    /*
     * Screen guddaa irratti sidebar state
     * mobile irraa hafee yoo resize godhame reset godha.
     */

    window.addEventListener('resize', function () {

        if (window.innerWidth > 992) {

            closeSidebar();

        }

    });

});

</script>



{{-- ========================================================
     EXISTING STACKED SCRIPTS
========================================================= --}}

@stack('scripts')


</body>

</html>