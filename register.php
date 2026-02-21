<!DOCTYPE html>
<html>
<head>
  <title>Register | Smart Attendance</title>
  <link rel="stylesheet" href="css/auth.css">
</head>
<body>

<div class="auth-card">
  <h2> Register</h2>

  <form method="POST" action="register_action.php">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Register</button>
  </form>

  <p style="text-align:center;margin-top:10px;">
    Already registered?
    <a href="index.php">Login</a>
  </p>
</div>

</body>
</html>
