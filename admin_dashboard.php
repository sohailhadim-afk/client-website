<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | AutoCheck</title>
<style>
  body{font-family:Poppins,sans-serif;background:#eef4f8;margin:0;padding:0;}
  nav{background:#0b3954;color:#fff;padding:14px 24px;display:flex;justify-content:space-between;}
  nav a{color:#fff;text-decoration:none;margin-left:16px;}
  .container{max-width:1100px;margin:30px auto;padding:0 20px;}
  .card{background:#fff;padding:20px;margin-bottom:20px;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
  h2{color:#0b3954;}
  table{width:100%;border-collapse:collapse;margin-top:10px;}
  th, td{border:1px solid #ccc;padding:10px;text-align:left;}
  th{background:#0b3954;color:#fff;}
  .btn{background:#087ea4;color:#fff;border:none;padding:8px 14px;border-radius:6px;cursor:pointer;margin-top:10px;}
  .btn:hover{background:#0b3954;}
</style>
</head>
<body>
<nav>
  <div>AutoCheck Admin</div>
  <div><a href="login.php">Logout</a></div>
</nav>

<div class="container">
  <h2>Welcome, Admin 👋</h2>

  <!-- Manage Users -->
  <div class="card">
    <h3>Manage Users</h3>
    <table>
      <tr><th>Name</th><th>Email</th><th>Actions</th></tr>
      <tr><td>John Doe</td><td>johndoe@example.com</td><td><button class="btn">Edit</button> <button class="btn">Deactivate</button></td></tr>
      <tr><td>Jane Smith</td><td>janesmith@example.com</td><td><button class="btn">Edit</button> <button class="btn">Deactivate</button></td></tr>
    </table>
  </div>

  <!-- Manage Vehicles -->
  <div class="card">
    <h3>Manage Vehicles</h3>
    <table>
      <tr><th>Owner</th><th>Vehicle</th><th>Actions</th></tr>
      <tr><td>John Doe</td><td>Toyota Corolla 2018</td><td><button class="btn">Edit</button></td></tr>
      <tr><td>Jane Smith</td><td>Ford Ranger 2020</td><td><button class="btn">Edit</button></td></tr>
    </table>
  </div>

  <!-- Manage Bookings -->
  <div class="card">
    <h3>Bookings</h3>
    <table>
      <tr><th>User</th><th>Vehicle</th><th>Date</th><th>Time</th><th>Status</th></tr>
      <tr><td>John Doe</td><td>Toyota Corolla 2018</td><td>2025-11-05</td><td>10:00 AM</td><td>Completed</td></tr>
      <tr><td>Jane Smith</td><td>Ford Ranger 2020</td><td>2025-11-10</td><td>02:00 PM</td><td>Pending</td></tr>
    </table>
  </div>
</div>
</body>
</html>


