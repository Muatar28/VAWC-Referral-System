<?php
session_start();
include('connection.php'); // make sure connection.php connects to your vawc_form database

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  // check user in database
  $sql = "SELECT * FROM users WHERE email='$email' AND password_hash='$password'";
  $result = $conn->query($sql);

  if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $_SESSION['user'] = $row['name'];
    $_SESSION['role'] = $row['role'];

    // Redirect based on role
    switch ($row['role']) {
      case 'frontdesk':
        header("Location: frontdesk_dashboard/fdo_index.php");
        break;
      case 'police':
        header("Location: police_dashboard/referred_police.php");
        break;
      case 'medical':
        header("Location: medical_dashboard/referred_medical.php");
        break;
      case 'prosecutor':
        header("Location: prosecutor_dashboard/referred_prosecutor.php");
        break;
      case 'mediation':
        header("Location: mediation_dashboard/referred_mediation.php");
        break;
      case 'admin':
        header("Location: template/index-2.php");
        break;
      default:
        header("Location: home.php");
    }
    exit();
  } else {
    $message = "Invalid email or password!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VAWC Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  
<meta name="autocomplete" content="off">
<meta name="google" content="notranslate">

  <style>
    body {
      background: linear-gradient(to right, #002147, #0b3d91);
      color: white;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background: #ffffff;
      color: #002147;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      padding: 40px;
      width: 400px;
    }
    .login-card h3 {
      color: #002147;
      font-weight: 700;
      text-align: center;
      margin-bottom: 20px;
    }
    .form-control:focus {
      border-color: #0b3d91;
      box-shadow: 0 0 5px rgba(11, 61, 145, 0.5);
    }
    .btn-login {
      background-color: #002147;
      color: white;
      width: 100%;
    }
    .btn-login:hover {
      background-color: #0b3d91;
    }
    .error {
      color: red;
      font-weight: 600;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h3><i class="bi bi-shield-lock-fill me-2"></i>VAWC Login</h3>
    <?php if($message != "") echo "<p class='error'>$message</p>"; ?>
    <form method="POST" action="">
	<form action="login.php" method="POST" autocomplete="off">

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>
      <button type="submit" class="btn btn-login mt-3"><i class="bi bi-box-arrow-in-right me-2"></i>Login</button>
    </form>
  </div>
</body>
</html>
