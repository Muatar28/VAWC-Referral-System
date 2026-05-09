<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VAWC System Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    :root {
      --navy: #0B1B36;
      --gold: #f5c542;
      --light: #f4f6f9;
    }

    body {
      background: linear-gradient(rgba(11, 27, 54, 0.7), rgba(11, 27, 54, 0.7)),
                  url('images/vawc.jpeg') no-repeat center center fixed;
      background-size: cover;
      color: white;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      margin: 0;
    }

    /* Header Styling */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.8rem 2rem;
      background: rgba(11, 27, 54, 0.9);
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 10px rgba(0,0,0,0.4);
      backdrop-filter: blur(8px);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo img {
      width: 65px;
      height: 65px;
      border-radius: 50%;
      border: 2px solid var(--gold);
      object-fit: cover;
    }

    .logo h3 {
      margin: 0;
      font-weight: 700;
      color: var(--gold);
      letter-spacing: 1px;
    }

    /* Navigation Links */
    .nav-links a {
      color: white;
      font-size: 1rem;
      margin-left: 25px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .nav-links a:hover {
      color: var(--gold);
      transform: translateY(-2px);
    }

    .nav-links i {
      font-size: 1.2rem;
    }

    /* Main Section */
    .main-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      text-align: center;
      padding: 0 2rem;
    }

    h1 {
      font-size: 2.7rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 1rem;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
    }

    p {
      font-size: 1.1rem;
      color: #eaeaea;
      margin-bottom: 2rem;
      max-width: 800px;
    }

    .btn-login {
      background-color: var(--gold);
      color: var(--navy);
      border: none;
      padding: 0.9rem 2.8rem;
      font-size: 1.1rem;
      font-weight: 600;
      border-radius: 0.6rem;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background-color: #fff;
      color: var(--navy);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    footer {
      position: fixed;
      bottom: 10px;
      width: 100%;
      text-align: center;
      color: #ddd;
      font-size: 0.9rem;
      background: rgba(0,0,0,0.3);
      padding: 5px 0;
    }

    /* Modal */
    .modal-content {
      background: #fff;
      color: #000;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    .modal-header {
      border-bottom: 2px solid var(--gold);
    }

    .modal-title {
      font-weight: 700;
      color: var(--navy);
    }

    .btn-close {
      background: none;
      border: none;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <header>
    <div class="logo">
      <img src="logo.png" alt="VAWC Logo">
      <h3>VAWC referral System</h3>
    </div>
    <nav class="nav-links">
      <a href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
      <a href="#" data-bs-toggle="modal" data-bs-target="#aboutModal"><i class="bi bi-info-circle"></i> About Us</a>
      <a href="#" data-bs-toggle="modal" data-bs-target="#contactModal"><i class="bi bi-envelope"></i> Contact Us</a>
    </nav>
  </header>

  <!-- Main Section -->
  <div class="main-content">
    <h1>Welcome to the Violence Against Women Center Portal</h1>
    <p>
      The Violence Against Women Center (VAWC) System ensures justice and support for victims through efficient digital complaint management,
      enabling collaboration across departments such as police, medical, legal, and social welfare.
    </p>
    <a href="login.php" class="btn-login">Access System</a>
  </div>

  <!-- Footer -->
  <footer>
    &copy; <?= date("Y"); ?> Violence Against Women Center — Official Management System
  </footer>

  <!-- About Modal -->
  <div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="aboutLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="aboutLabel"><i class="bi bi-info-circle"></i> About VAWC System</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          The Violence Against Women Center (VAWC) System is a centralized digital platform developed to streamline complaint registration,
          monitoring, and coordination among concerned departments. It strengthens transparency, accountability, and victim safety.
        </div>
      </div>
    </div>
  </div>

  <!-- Contact Modal -->
  <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contactLabel"><i class="bi bi-envelope"></i> Contact Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p><strong>Violence Against Women Center</strong><br>
          Government Complex, Multan, Pakistan<br>
          Phone: +92-61-XXXXXXX<br>
          Email: <a href="mailto:vawc.office@gmail.com">vawc.office@gmail.com</a></p>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
