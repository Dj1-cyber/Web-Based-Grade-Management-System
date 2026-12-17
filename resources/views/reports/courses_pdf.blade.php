<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Course Report</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:13px;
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

            border:1px solid #000;

        }

        th{

            background:#f1f1f1;
            padding:8px;

        }

        td{

            padding:7px;

        }

        .footer{

            margin-top:30px;
            text-align:right;
            font-size:12px;

        }

    </style>

</head>

<body>

<h2>Web-Based Grade Management System</h2>

<h3>Web-Based Grade Management System</h3>

<h4>Course Report</h4>

<p>

Generated on:
{{ now()->format('d M Y H:i') }}

</p>

<table>

<thead>

<tr>

    <th>#</th>

    <th>Course Code</th>

    <th>Course Name</th>

    <th>Credit Hours</th>

</tr>

</thead>

<tbody>

@foreach($courses as $course)

<tr>

    <td>{{ $loop->iteration }}</td>

    <td>{{ $course->course_code }}</td>

    <td>{{ $course->course_name }}</td>

    <td>{{ $course->credit_hours }}</td>

</tr>

@endforeach

</tbody>

</table>

<br>

<h4>

Total Courses :

{{ $courses->count() }}

</h4>

<div class="footer">

Printed by Web-Based Grade Management System

</div>

</body>

</html>