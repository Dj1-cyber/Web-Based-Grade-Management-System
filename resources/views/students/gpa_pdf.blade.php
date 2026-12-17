<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">

    <title>Student GPA Report</title>

    <style>

        body{
            font-family: DejaVu Sans;
            font-size:12px;
        }

        h1,h2,h3{
            text-align:center;
            margin:0;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        table,th,td{
            border:1px solid black;
        }

        th{
            background:#dddddd;
            padding:6px;
        }

        td{
            padding:6px;
        }

        .info{
            margin-top:20px;
        }

        .footer{
            margin-top:40px;
            text-align:right;
        }

    </style>

</head>

<body>

<h1>Web-Based Grade Management System</h1>

<h2>Student GPA Report</h2>

<hr>

<div class="info">

<b>Student ID:</b> {{ $student->student_id }} <br>

<b>Name:</b> {{ $student->name }} <br>

<b>Email:</b> {{ $student->email }} <br>

<b>Phone:</b> {{ $student->phone }}

</div>


<table>

<thead>

<tr>

<th>Course</th>
<th>Credit</th>
<th>Score</th>
<th>Grade</th>
<th>Grade Point</th>
<th>Quality Point</th>

</tr>

</thead>

<tbody>

@foreach($grades as $grade)

<tr>

<td>{{ $grade->course->course_name }}</td>

<td>{{ $grade->course->credit_hours }}</td>

<td>{{ $grade->score }}</td>

<td>{{ $grade->grade }}</td>

<td>{{ number_format($grade->grade_point,2) }}</td>

<td>{{ number_format($grade->quality_point,2) }}</td>

</tr>

@endforeach

</tbody>

</table>


<h3 style="margin-top:25px;">

Total Credits :
{{ $summary['total_credits'] }}

</h3>

<h3>

Total Quality Points :
{{ number_format($summary['total_grade_points'],2) }}

</h3>


<h2 style="margin-top:30px;">

Overall GPA :
{{ number_format($gpa,2) }}

</h2>


<div class="footer">

________________________

<br>

Registrar Signature

</div>

</body>

</html>