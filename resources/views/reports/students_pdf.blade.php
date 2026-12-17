<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Student Academic Report</title>

    <style>

        @page {
            margin: 30px 35px 55px 35px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
            margin: 0;
            padding: 0;
        }


        /* ==========================================
           UNIVERSITY HEADER
        ========================================== */

        .university-header {
            text-align: center;
            border-bottom: 2px solid #1f4e79;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .university-name {
            font-size: 20px;
            font-weight: bold;
            color: #1f4e79;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .university-system {
            font-size: 11px;
            color: #555;
            margin-top: 4px;
        }

        .report-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            color: #222;
            text-transform: uppercase;
        }

        .department-name {
            font-size: 11px;
            font-weight: bold;
            margin-top: 5px;
            color: #444;
        }


        /* ==========================================
           REPORT META
        ========================================== */

        .report-meta {
            width: 100%;
            margin-bottom: 15px;
        }

        .report-meta td {
            padding: 3px 0;
            vertical-align: top;
        }

        .meta-label {
            font-weight: bold;
            color: #555;
            width: 90px;
        }


        /* ==========================================
           SECTION TITLE
        ========================================== */

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #1f4e79;
            text-transform: uppercase;
            border-bottom: 1px solid #b8c7d9;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }


        /* ==========================================
           STUDENT INFORMATION
        ========================================== */

        .student-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .student-info td {
            border: 1px solid #d9d9d9;
            padding: 7px 8px;
        }

        .student-info .label {
            width: 18%;
            font-weight: bold;
            background-color: #f2f5f8;
            color: #444;
        }

        .student-info .value {
            width: 32%;
        }


        /* ==========================================
           ACADEMIC REPORT TABLE
        ========================================== */

        .academic-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            margin-bottom: 18px;
        }

        .academic-table thead {
            display: table-header-group;
        }

        .academic-table th {
            background-color: #1f4e79;
            color: #ffffff;
            border: 1px solid #163a5b;
            padding: 7px 5px;
            text-align: center;
            font-size: 8.5px;
        }

        .academic-table td {
            border: 1px solid #d0d0d0;
            padding: 6px 5px;
            font-size: 8.5px;
        }

        .academic-table tr {
            page-break-inside: avoid;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .course-code {
            font-weight: bold;
        }


        /* ==========================================
           ACADEMIC SUMMARY
        ========================================== */

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .summary-table td {
            border: 1px solid #d9d9d9;
            padding: 8px;
        }

        .summary-label {
            background-color: #f2f5f8;
            font-weight: bold;
            width: 25%;
        }

        .summary-value {
            font-size: 11px;
            font-weight: bold;
            color: #1f4e79;
            text-align: center;
            width: 25%;
        }


        /* ==========================================
           FOOTER
        ========================================== */

        .footer {
            position: fixed;
            bottom: -35px;
            left: 0;
            right: 0;
            height: 35px;

            border-top: 1px solid #cfcfcf;

            text-align: center;

            font-size: 8px;
            color: #777;

            padding-top: 7px;
        }

        .footer-title {
            font-weight: bold;
            color: #555;
        }


        /* ==========================================
           HELPERS
        ========================================== */

        .muted {
            color: #777;
        }

        .bold {
            font-weight: bold;
        }

    </style>

</head>


<body>


    {{-- ==========================================
         UNIVERSITY HEADER
    ========================================== --}}

    <div class="university-header">

        <div class="university-name">
            Web-Based Grade Management System
        </div>

        <div class="university-system">
            Grade Management System
        </div>

        <div class="report-title">
            Student Academic Report
        </div>

        @if($departmentName)
            <div class="department-name">
                {{ $departmentName }}
            </div>
        @endif

    </div>


    {{-- ==========================================
         REPORT META
    ========================================== --}}

    <table class="report-meta">

        <tr>

            <td class="meta-label">
                Report Type:
            </td>

            <td>
                Academic Report
            </td>

            <td class="meta-label">
                Generated:
            </td>

            <td>
                {{ now()->format('d M Y') }}
            </td>

        </tr>

    </table>


    {{-- ==========================================
         STUDENT INFORMATION
    ========================================== --}}

    <div class="section-title">
        Student Information
    </div>


    <table class="student-info">

        <tr>

            <td class="label">
                Student ID
            </td>

            <td class="value">
                {{ $student->student_id }}
            </td>

            <td class="label">
                Student Name
            </td>

            <td class="value">
                {{ $student->name }}
            </td>

        </tr>


        <tr>

            <td class="label">
                Email
            </td>

            <td class="value">
                {{ $student->email }}
            </td>

            <td class="label">
                Phone
            </td>

            <td class="value">
                {{ $student->phone }}
            </td>

        </tr>

    </table>


    {{-- ==========================================
         ACADEMIC REPORT
    ========================================== --}}

    <div class="section-title">
        Academic Report
    </div>


    <table class="academic-table">

        <thead>

            <tr>

                <th style="width: 6%;">
                    #
                </th>

                <th style="width: 16%;">
                    Course Code
                </th>

                <th style="width: 28%;">
                    Course Name
                </th>

                <th style="width: 9%;">
                    Credit
                </th>

                <th style="width: 10%;">
                    Score
                </th>

                <th style="width: 9%;">
                    Grade
                </th>

                <th style="width: 11%;">
                    Grade Point
                </th>

                <th style="width: 11%;">
                    Semester
                </th>

            </tr>

        </thead>


        <tbody>

            @forelse($grades as $index => $grade)

                <tr>

                    <td class="text-center">
                        {{ $index + 1 }}
                    </td>

                    <td class="text-center course-code">
                        {{ $grade->course->course_code ?? 'N/A' }}
                    </td>

                    <td class="text-left">
                        {{ $grade->course->course_name ?? 'N/A' }}
                    </td>

                    <td class="text-center">
                        {{ $grade->course->credit_hours ?? 0 }}
                    </td>

                    <td class="text-center">
                        {{ number_format((float) ($grade->score ?? 0), 2) }}
                    </td>

                    <td class="text-center bold">
                        {{ $grade->grade ?? 'N/A' }}
                    </td>

                    <td class="text-center">
                        {{ number_format((float) ($grade->grade_point ?? 0), 2) }}
                    </td>

                    <td class="text-center">
                        {{ $grade->semester ?? 'N/A' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center muted">
                        No academic records available.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


    {{-- ==========================================
         ACADEMIC SUMMARY
    ========================================== --}}

    <div class="section-title">
        Academic Summary
    </div>


    <table class="summary-table">

        <tr>

            <td class="summary-label">
                Total Courses
            </td>

            <td class="summary-value">
                {{ $totalCourses }}
            </td>

            <td class="summary-label">
                Total Credits
            </td>

            <td class="summary-value">
                {{ $totalCredits }}
            </td>

        </tr>


        <tr>

            <td class="summary-label">
                GPA
            </td>

            <td class="summary-value">
                {{ number_format((float) $gpa, 2) }}
            </td>

            <td class="summary-label">
                CGPA
            </td>

            <td class="summary-value">
                {{ number_format((float) $cgpa, 2) }}
            </td>

        </tr>

    </table>


    {{-- ==========================================
         PROFESSIONAL FOOTER
         
         IMPORTANT:
         NO REGISTRAR SIGNATURE
    ========================================== --}}

    <div class="footer">

        <span class="footer-title">
            Web-Based Grade Management System
        </span>

        &nbsp; | &nbsp;

        Student Academic Report

        &nbsp; | &nbsp;

        Generated {{ now()->format('d M Y H:i') }}

    </div>


</body>

</html>