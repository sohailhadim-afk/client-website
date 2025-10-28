<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | AutoCheck</title>
<style>
  body{font-family:Poppins,sans-serif;background:#f4f8fb;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}
  .box{background:#fff;padding:40px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);width:350px;text-align:center;}
  input{width:90%;padding:10px;margin:10px 0;border-radius:6px;border:1px solid #ccc;}
  .btn{width:95%;padding:10px;border:none;background:#087ea4;color:#fff;border-radius:6px;cursor:pointer;}
  .btn:hover{background:#0b3954;}
  a{color:#087ea4;text-decoration:none;}
</style>
</head>
<body>
<div class="box">
  <h2>Login</h2>
  <input type="text" placeholder="Email or Username"><br>
  <input type="password" placeholder="Password"><br>
  
  <!-- REDIRECT TO USER DASHBOARD -->
<button class="btn" onclick="window.location.href='../user_dashbaord.php'">Login as User</button>

  
  <!-- REDIRECT TO ADMIN DASHBOARD -->
<button class="btn" onclick="window.location.href='../admin_dashboard.php'">Login as Admin</button>
  
  <p><a href="register.php">Don't have an account? Register</a></p>
</div>
</body>
</html>
