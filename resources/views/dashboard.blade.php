<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

body{
    margin:0;
    padding:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#1cc88a,#4e73df);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.dashboard-box{
    background:white;
    padding:40px;
    width:350px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.dashboard-box h2{
    margin-bottom:25px;
}

.btn{
    display:block;
    width:100%;
    padding:12px;
    margin-bottom:15px;
    text-decoration:none;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

.students-btn{
    background:#4e73df;
    color:white;
}

.students-btn:hover{
    background:#2e59d9;
}

.logout-btn{
    background:#e74a3b;
    color:white;
}

.logout-btn:hover{
    background:#c0392b;
}

</style>

</head>

<body>

<div class="dashboard-box">

<h2>Dashboard</h2>

<a href="/students" class="btn students-btn">View Students</a>

<form method="POST" action="/logout">
@csrf
<button type="submit" class="btn logout-btn">Logout</button>
</form>

</div>

</body>
</html>
