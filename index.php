<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Login | Smart Attendance</title>
  <link rel="stylesheet" href="css/auth.css">
</head>
<body>

<div class="auth-card">
  <h2>⚙ Smart Attendance Login</h2>

  <?php if(isset($_GET['msg'])){ ?>
    <p style="color:red;text-align:center;">
      <?php echo htmlspecialchars($_GET['msg']); ?>
    </p>
  <?php } ?>

  <form method="POST" action="login_action.php">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Login</button>
  </form>

  <p style="text-align:center;margin-top:10px;">
    Not registered?
    <a href="register.php">Register here</a>
  </p>
</div>

</body>
</html>
