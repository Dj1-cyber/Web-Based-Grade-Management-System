<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>Student CGPA Report</title>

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
    border:1px solid #000;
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

<h2>Student CGPA Report</h2>

<hr>

<div class="info">

<b>Student ID:</b> {{ $student->student_id }}<br>

<b>Name:</b> {{ $student->name }}<br>

<b>Email:</b> {{ $student->email }}<br>

<b>Phone:</b> {{ $student->phone }}

</div>

<h3 style="margin-top:20px;">
Semester Summary
</h3>

<table>

<thead>

<tr>

<th>Academic Year</th>
<th>Semester</th>
<th>Total Credits</th>
<th>Semester GPA</th>

</tr>

</thead>

<tbody>

@foreach($summary as $item)

<tr>

<td>{{ $item['academic_year'] }}</td>

<td>{{ $item['semester'] }}</td>

<td>{{ $item['credits'] }}</td>

<td>{{ number_format($item['gpa'],2) }}</td>

</tr>

@endforeach

</tbody>

</table>

<h2 style="margin-top:30px;">

Overall CGPA :
{{ number_format($cgpa,2) }}

</h2>

<div class="footer">

________________________

<br>

Registrar Signature

</div>

</body>

</html>