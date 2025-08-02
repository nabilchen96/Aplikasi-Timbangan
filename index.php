<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      height: 100vh;
      background-color: #6c757d;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <h4 class="text-center">Login To</h4>
    <h2 class="text-center mb-4">Scale App</h2>
    
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="post" action="login_proses.php">
      <div class="mb-3">
        <label>Email <sup class="text-danger">*</sup></label>
        <input type="email" class="form-control" placeholder="Email" name="email" required>
      </div>
      <div class="mb-3">
        <label>Password <sup class="text-danger">*</sup></label>
        <input type="password" class="form-control" placeholder="Password" name="password" required>
      </div>
      <button class="btn btn-primary w-100" type="submit">Login</button>
    </form>
  </div>

</body>
</html>
