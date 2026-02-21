<?php
include "db.php";

$name  = trim($_POST['name']);
$email = strtolower(trim($_POST['email']));
$pass  = $_POST['password'];

/* ======================
   VALIDATION
====================== */
if ($name == "" || $email == "" || $pass == "") {
    header("Location: register.php?msg=All fields required");
    exit;
}

/* ======================
   CHECK DUPLICATE
====================== */
$check = mysqli_query($conn,
    "SELECT id FROM students WHERE email='$email'"
);

if (mysqli_num_rows($check) > 0) {
    header("Location: register.php?msg=Email already registered");
    exit;
}

/* ======================
   INSERT STUDENT
====================== */
$hashed = password_hash($pass, PASSWORD_DEFAULT);

mysqli_query($conn,
    "INSERT INTO students (name,email,password,role)
     VALUES ('$name','$email','$hashed','student')"
);

/* ======================
   SEND WELCOME EMAIL
====================== */
$subject = "🎉 Welcome to Smart Attendance System";

$message = "
<html>
<body style='font-family:Arial;background:#0f0f10;color:#fff'>
  <div style='max-width:520px;margin:auto;
              border:2px solid #e11d2f;
              padding:20px;border-radius:10px'>

    <h2 style='color:#e11d2f'>Welcome, $name 👋</h2>

    <p>You have been successfully registered on the
    <b>Smart Attendance System</b>.</p>

    <p>You can now:</p>
    <ul>
      <li>Login to your dashboard</li>
      <li>View assessments</li>
      <li>Receive class reminders</li>
    </ul>

    <p style='margin-top:20px'>
      🔗 Website: <b>https://geca.fun</b>
    </p>

    <hr style='border-color:#333'>

    <p style='font-size:12px;color:#aaa'>
      GECA | Mechanical Department
    </p>
  </div>
</body>
</html>
";

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= "From: welcome@geca.fun\r\n";

mail($email, $subject, $message, $headers);

/* ======================
   REDIRECT TO LOGIN
====================== */
header("Location: index.php?msg=Registration successful. Please login");
exit;
