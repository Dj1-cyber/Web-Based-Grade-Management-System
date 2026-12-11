<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Teacher Report</title>

<style>

body{
    font-family: DejaVu Sans;
    font-size:12px;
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
}

th,td{
    padding:8px;
}

h2,h3{
    text-align:center;
}

</style>

</head>

<body>

<h2>University Grade Management System</h2>

<h3>Teacher Report</h3>

<table>

<thead>

<tr>

<th>#</th>
<th>Teacher ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>

</tr>

</thead>

<tbody>

@foreach($teachers as $teacher)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $teacher->teacher_id }}</td>

<td>{{ $teacher->name }}</td>

<td>{{ $teacher->email }}</td>

<td>{{ $teacher->phone }}</td>

</tr>

@endforeach

</tbody>

</table>

<br>

Generated:
{{ now()->format('d M Y H:i') }}

</body>

</html>