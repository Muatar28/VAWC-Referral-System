<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logout - VAWC System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #002147, #0b3d91);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }
    .logout-card {
      background: #ffffff;
      color: #002147;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      padding: 40px;
      width: 420px;
      text-align: center;
    }
    .logout-card h3 {
      color: #002147;
      font-weight: 700;
    }
    .btn-login {
      background-color: #002147;
      color: white;
      width: 100%;
    }
    .btn-login:hover {
      background-color: #0b3d91;
    }
  </style>
</head>
<body>
  <div class="logout-card">
    <h3><i class="bi bi-door-closed-fill me-2"></i>You have been logged out</h3>
    <p class="mt-3">Thank you for using the <strong>VAWC Management System</strong>.</p>
    <p class="text-muted">You can safely close this window or return to login.</p>
    <a href="login.php" class="btn btn-login mt-3"><i class="bi bi-box-arrow-in-right me-2"></i>Return to Login</a>
  </div>
</body>
</html>
