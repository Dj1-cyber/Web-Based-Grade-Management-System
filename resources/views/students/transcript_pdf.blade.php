<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">

    <title>Official Transcript</title>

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

<h2>Official Academic Transcript</h2>

<hr>

<div class="info">

<b>Student ID:</b>
{{ $student->student_id }}

<br>

<b>Name:</b>
{{ $student->name }}

<br>

<b>Email:</b>
{{ $student->email }}

<br>

<b>Phone:</b>
{{ $student->phone }}

</div>


<table>

<thead>

<tr>

<th>Academic Year</th>

<th>Semester</th>

<th>Course</th>

<th>Credit</th>

<th>Score</th>

<th>Grade</th>

<th>Point</th>

</tr>

</thead>

<tbody>

@foreach($grades as $grade)

<tr>

<td>{{ $grade->academic_year }}</td>

<td>{{ $grade->semester }}</td>

<td>{{ $grade->course->course_name }}</td>

<td>{{ $grade->course->credit_hours }}</td>

<td>{{ $grade->score }}</td>

<td>{{ $grade->grade }}</td>

<td>{{ number_format($grade->grade_point,2) }}</td>

</tr>

@endforeach

</tbody>

</table>


<h3 style="margin-top:25px;">
Semester Summary
</h3>

<table>

<tr>

<th>Academic Year</th>

<th>Semester</th>

<th>Total Credits</th>

<th>Semester GPA</th>

</tr>

@foreach($summary as $item)

<tr>

<td>{{ $item['academic_year'] }}</td>

<td>{{ $item['semester'] }}</td>

<td>{{ $item['credits'] }}</td>

<td>{{ number_format($item['gpa'],2) }}</td>

</tr>

@endforeach

</table>


<h2 style="margin-top:30px;">

Final CGPA :
{{ number_format($cgpa,2) }}

</h2>


<div class="footer">

________________________

<br>

Registrar Signature

</div>

</body>

</html>