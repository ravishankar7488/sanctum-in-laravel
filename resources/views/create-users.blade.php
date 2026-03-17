<!DOCTYPE html>
<html>
<head>
<title>Create User</title>

<style>

body{
    margin:0;
    padding:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#36b9cc,#4e73df);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.signup-box{
    background:white;
    padding:40px;
    width:340px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.signup-box h2{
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
    padding:10px;
    background:#1cc88a;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#17a673;
}

.login-link{
    text-align:center;
    margin-top:15px;
}

.login-link a{
    text-decoration:none;
    color:#4e73df;
    font-weight:bold;
}

.login-link a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="signup-box">

<h2>Create User</h2>

<form method="POST" action="/create-users">

@csrf

<label>Name</label>
<input type="text" name="name" placeholder="Enter your name" required>

<label>Email</label>
<input type="email" name="email" placeholder="Enter your email" required>

<label>Password</label>
<input type="password" name="password" placeholder="Enter password" required>

<button type="submit">Create User</button>

</form>

<div class="login-link">
Already have an account?<br>
<a href="/">Login</a>
</div>

</div>

</body>
</html>
