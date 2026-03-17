<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{
    margin:0;
    padding:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    background:white;
    padding:40px;
    width:320px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.login-box h2{
    text-align:center;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:20px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}

button{
    width:100%;
    padding:10px;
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

.signup{
    text-align:center;
    margin-top:15px;
}

.signup a{
    text-decoration:none;
    color:#4e73df;
    font-weight:bold;
}

.signup a:hover{
    text-decoration:underline;
}
</style>

</head>

<body>

<div class="login-box">

<h2>User Login</h2>

<form method="POST" action="/login">
@csrf

<label>Email</label>
<input type="email" name="email" placeholder="Enter your email" required>

<label>Password</label>
<input type="password" name="password" placeholder="Enter password" required>

<button type="submit">Login</button>

</form>

<div class="signup">
New User?<br>
<a href="/create-users">Sign Up</a>
</div>

</div>

</body>
</html>