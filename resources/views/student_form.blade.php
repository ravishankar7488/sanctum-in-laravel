<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>

<style>

body{
    margin:0;
    padding:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#f6c23e,#36b9cc);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.form-box{
    background:white;
    padding:40px;
    width:350px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.form-box h2{
    text-align:center;
    margin-bottom:25px;
}

label{
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}

button{
    width:100%;
    padding:12px;
    background:#4e73df;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#2e59d9;
}

</style>

</head>

<body>

<div class="form-box">

<h2>Add Student</h2>

<form action="/save-student" method="POST">
@csrf

<label>Name</label>
<input type="text" name="name" placeholder="Enter student name" required>

<label>Email</label>
<input type="email" name="email" placeholder="Enter student email" required>

<label>Age</label>
<input type="number" name="age" placeholder="Enter age" required>

<button type="submit">Save Student</button>

</form>

</div>

</body>
</html>
