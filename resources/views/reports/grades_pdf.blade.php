<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Grade Report</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
        }

        h2,h3,h4{
            text-align:center;
            margin:0;
        }

        p{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table,th,td{
            border:1px solid black;
        }

        th{
            background:#eeeeee;
            padding:8px;
        }

        td{
            padding:7px;
        }

        .footer{
            margin-top:30px;
            text-align:right;
            font-size:11px;
        }

    </style>

</head>

<body>

<h2>Web-Based Grade Management System</h2>

<h3>Web-Based Grade Management System</h3>

<h4>Grade Report</h4>

<p>

Generated:
{{ now()->format('d M Y H:i') }}

</p>

<table>

<thead>

<tr>

<th>#</th>
<th>Student</th>
<th>Course</th>
<th>Academic Year</th>
<th>Semester</th>
<th>Score</th>
<th>Grade</th>
<th>Grade Point</th>

</tr>

</thead>

<tbody>

@foreach($grades as $grade)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $grade->student->name }}</td>

<td>{{ $grade->course->course_name }}</td>

<td>{{ $grade->academic_year }}</td>

<td>{{ $grade->semester }}</td>

<td>{{ $grade->score }}</td>

<td>{{ $grade->grade }}</td>

<td>{{ number_format($grade->grade_point,2) }}</td>

</tr>

@endforeach

</tbody>

</table>

<br>

<h4>

Total Grade Records : {{ $grades->count() }}

</h4>

<div class="footer">

Printed by Web-Based Grade Management System

</div>

</body>

</html>