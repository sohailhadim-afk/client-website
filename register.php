<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | AutoCheck</title>
<style>
  body{font-family:Poppins,sans-serif;background:#f4f8fb;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}
  .box{background:#fff;padding:40px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);width:400px;text-align:center;}
  input{width:90%;padding:10px;margin:10px 0;border-radius:6px;border:1px solid #ccc;}
  .btn{width:95%;padding:10px;border:none;background:#087ea4;color:#fff;border-radius:6px;cursor:pointer;margin-top:10px;}
  .btn:hover{background:#0b3954;}
  a{color:#087ea4;text-decoration:none;display:block;margin-top:10px;}
</style>
</head>
<body>
<div class="box">
  <h2>Create Account</h2>
  <input type="text" placeholder="Full Name"><br>
  <input type="email" placeholder="Email Address"><br>
  <input type="password" placeholder="Password"><br>
  <input type="password" placeholder="Confirm Password"><br>
  
  <button class="btn" onclick="window.location.href='login.php'">Register</button>
  
  <a href="login_user.php">Already have an account? Login</a>
  <a href="index.php">Back to Home</a>
</div>
</body>
</html>
