<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard | AutoCheck</title>
<style>
  body{font-family:Poppins,sans-serif;background:#f4f8fb;margin:0;padding:0;}
  nav{background:#0b3954;color:#fff;padding:14px 24px;display:flex;justify-content:space-between;}
  nav a{color:#fff;text-decoration:none;margin-left:16px;}
  .container{max-width:1000px;margin:30px auto;padding:0 20px;}
  .card{background:#fff;padding:20px;margin-bottom:20px;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
  h2{color:#0b3954;}
  input, select{padding:8px;width:95%;margin:8px 0;border-radius:6px;border:1px solid #ccc;}
  .btn{background:#087ea4;color:#fff;border:none;padding:8px 14px;border-radius:6px;cursor:pointer;margin-top:10px;}
  .btn:hover{background:#0b3954;}
  table{width:100%;border-collapse:collapse;margin-top:10px;}
  th, td{border:1px solid #ccc;padding:10px;text-align:left;}
  th{background:#0b3954;color:#fff;}
</style>
</head>
<body>
<nav>
  <div>AutoCheck</div>
  <div><a href="login.php">Logout</a></div>
</nav>

<div class="container">
  <h2>Welcome, User 👋</h2>
  
  <!-- Profile -->
  <div class="card">
    <h3>My Profile</h3>
    <p><strong>Name:</strong> John Doe</p>
    <p><strong>Email:</strong> johndoe@example.com</p>
  </div>
  
  <!-- Vehicles -->
  <div class="card">
    <h3>My Vehicles</h3>
    <ul>
      <li>Toyota Corolla 2018</li>
      <li>Ford Ranger 2020</li>
    </ul>
  </div>
  
  <!-- Book Inspection -->
  <div class="card">
    <h3>Book an Inspection</h3>
    <form>
      <label>Vehicle:</label>
      <select>
        <option>Toyota Corolla 2018</option>
        <option>Ford Ranger 2020</option>
      </select><br>
      <label>Date:</label>
      <input type="date"><br>
      <label>Time:</label>
      <input type="time"><br>
      <button type="button" class="btn">Book Now</button>
    </form>
  </div>
  
  <!-- Booking History -->
  <div class="card">
    <h3>Booking History</h3>
    <table>
      <tr>
        <th>Vehicle</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
      </tr>
      <tr>
        <td>Toyota Corolla 2018</td>
        <td>2025-11-05</td>
        <td>10:00 AM</td>
        <td>Completed</td>
      </tr>
      <tr>
        <td>Ford Ranger 2020</td>
        <td>2025-11-10</td>
        <td>02:00 PM</td>
        <td>Pending</td>
      </tr>
    </table>
  </div>

</div>
</body>
</html>

