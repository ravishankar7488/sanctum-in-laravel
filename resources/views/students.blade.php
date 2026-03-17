<!DOCTYPE html>
<html>
<head>
<title>Students</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    margin:0;
    padding:40px;
    background:linear-gradient(135deg,#36b9cc,#4e73df);
}

.container{
    max-width:900px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:25px;
}

.form-box{
    margin-bottom:30px;
}

input{
    padding:8px;
    margin-right:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    padding:8px 14px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.add-btn{
    background:#1cc88a;
    color:white;
}

.add-btn:hover{
    background:#17a673;
}

.delete-btn{
    background:#e74a3b;
    color:white;
}

.delete-btn:hover{
    background:#c0392b;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

th{
    background:#f2f2f2;
}

</style>

</head>

<body>

<div class="container">

<h2>Students</h2>

<div class="form-box">

<form method="POST" action="/students">
@csrf

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="number" name="age" placeholder="Age" required>

<button type="submit" class="add-btn">Add Student</button>

</form>

</div>

<table>

<tr>
<th>Name</th>
<th>Email</th>
<th>Age</th>
<th>Action</th>
</tr>

@foreach($students as $student)

<tr>

<td>{{ $student->name }}</td>
<td>{{ $student->email }}</td>
<td>{{ $student->age }}</td>

<td>

<form method="POST" action="/students/{{ $student->id }}">
@csrf
@method('DELETE')
<button type="submit" class="delete-btn">Delete</button>
</form>

</td>

</tr>

@endforeach

</table>

</div>

</body>
</html>
