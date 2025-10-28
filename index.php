<!-- index.php -->
<?php
  // You can add PHP code later for dynamic content
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AutoCheck | Vehicle Inspection Services</title>
  <meta name="description" content="AutoCheck offers professional vehicle inspection, roadworthiness testing, and diagnostics for dealerships and individuals.">
  <meta name="keywords" content="vehicle inspection, roadworthy, car check, diagnostics, autocheck, WEDOIT">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* ===== BASIC RESET ===== */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: "Poppins", sans-serif;
      line-height: 1.6;
      color: #222;
      background-color: #f7f9fb;
    }

    /* ===== NAVIGATION BAR ===== */
    nav {
      width: 100%;
      background: #0b3954;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 100;
    }
    nav h1 {
      font-size: 1.5rem;
      letter-spacing: 1px;
    }
    .menu {
      position: relative;
    }
    .menu button {
      background: #087ea4;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }
    .dropdown {
      display: none;
      position: absolute;
      right: 0;
      background: white;
      color: #333;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      margin-top: 10px;
      overflow: hidden;
    }
    .dropdown a {
      display: block;
      padding: 10px 20px;
      text-decoration: none;
      color: #333;
    }
    .dropdown a:hover {
      background: #f0f0f0;
    }

    /* ===== HERO SECTION ===== */
    .hero {
      background: url('assets/images/car-bg.jpg') center/cover no-repeat;
      height: 90vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #fff;
      padding: 0 20px;
      position: relative;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.45);
      z-index: 1;
    }
    .hero * {
      position: relative;
      z-index: 2;
    }
    .hero h2 {
      font-size: 3rem;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.4);
    }
    .hero p {
      font-size: 1.2rem;
      margin: 20px 0;
      max-width: 600px;
    }
    .hero a {
      background: #087ea4;
      color: #fff;
      text-decoration: none;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .hero a:hover {
      background: #0b3954;
    }

    /* ===== SECTIONS ===== */
    section {
      padding: 80px 40px;
      text-align: center;
      max-width: 1000px;
      margin: auto;
    }
    section h3 {
      color: #0b3954;
      font-size: 2rem;
      margin-bottom: 20px;
    }
    section p {
      font-size: 1.1rem;
      color: #555;
    }

    /* ===== CONTACT FORM ===== */
    form {
      max-width: 600px;
      margin: 30px auto;
      display: flex;
      flex-direction: column;
      gap: 15px;
      text-align: left;
    }
    form input, form textarea {
      padding: 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 1rem;
      width: 100%;
    }
    form button {
      background: #087ea4;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s;
    }
    form button:hover {
      background: #0b3954;
    }

    /* ===== FOOTER ===== */
    footer {
      background: #0b3954;
      color: white;
      text-align: center;
      padding: 20px;
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width:768px){
      .hero h2 { font-size: 2rem; }
      nav { flex-direction: column; }
      section { padding: 60px 20px; }
    }
    html {
      scroll-behavior: smooth;
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav>
    <h1>AutoCheck</h1>
    <div class="menu">
      <button id="menuBtn">Menu ▼</button>
      <div class="dropdown" id="dropdownMenu">
        <a href="auth/login.php">Login as User</a>
        <a href="admin/login.php">Login as Admin</a>
        <a href="auth/register.php">Register</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="hero">
    <h2>Professional Vehicle Inspection Services</h2>
    <p>Your trusted dealership partner for safe, reliable, and certified inspections.</p>
    <a href="auth/register.php">Book Your Inspection</a>
  </div>

  <!-- About Section -->
  <section id="about">
    <h3>About Us</h3>
    <p>
      At <strong>AutoCheck</strong>, we specialize in comprehensive vehicle inspections designed
      to keep you safe on the road. Our expert technicians deliver fast, reliable assessments
      using the latest diagnostic tools. Whether you’re buying, selling, or maintaining your car,
      our digital booking platform makes the process simple and convenient.
    </p>
  </section>

  <!-- Services Section -->
  <section id="services">
    <h3>Our Services</h3>
    <p>
      ✔️ Pre-Purchase Inspections<br>
      ✔️ Roadworthiness Testing<br>
      ✔️ Engine & Safety Diagnostics<br>
      ✔️ Digital Vehicle History Reports<br>
      ✔️ Quick Online Bookings
    </p>
  </section>

  <!-- Contact Section -->
  <section id="contact">
    <h3>Contact Us</h3>
    <p>Need an inspection? Fill in the form below or contact us directly.<br><br>
      📞 081 489 8049<br>
      📧 info@autocheck.co.za
    </p>

    <form action="https://formspree.io/f/mldodblz" method="POST" onsubmit="return handleSubmit(event)">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="tel" name="phone" placeholder="Phone Number" required>
      <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </section>

  <!-- Footer -->
  <footer>
    &copy; <?php echo date("Y"); ?> AutoCheck Dealership | Designed by WEDOIT
  </footer>

  <!-- JavaScript for Mobile Menu + Form Alert -->
  <script>
    // Toggle dropdown menu on mobile
    const menuBtn = document.getElementById("menuBtn");
    const dropdownMenu = document.getElementById("dropdownMenu");
    menuBtn.addEventListener("click", () => {
      dropdownMenu.style.display = dropdownMenu.style.display === "block" ? "none" : "block";
    });

    // Simple success alert on form submit
    function handleSubmit(e) {
      alert("Thank you! Your message has been sent successfully.");
      return true; // continue submitting to Formspree
    }
  </script>

</body>
</html>
