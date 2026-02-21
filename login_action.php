<?php
include "db.php";
session_start();

$email = strtolower(trim($_POST['email']));
$pass  = $_POST['password'];

/* ================= ADMIN LOGIN ================= */

// 🔐 Fixed admin password
$ADMIN_PASS = "Admin@123";

// 📧 Master admin (jise alert milega)
$MASTER_ADMIN_EMAIL = "tishalanguages@gmail.com";

if ($pass === $ADMIN_PASS) {

    // check if admin already exists
    $q = mysqli_query($conn,
        "SELECT * FROM admins WHERE email='$email'"
    );

    if (mysqli_num_rows($q) == 0) {

        // 🔥 FIRST TIME ADMIN LOGIN
        $name = explode('@', $email)[0];

        mysqli_query($conn,
            "INSERT INTO admins (name,email,first_login_done)
             VALUES ('$name','$email','YES')"
        );

        // 🔔 EMAIL ALERT TO MASTER ADMIN
        $subject = "🚨 New Admin Login Alert";
        $message = "
Hello Admin,

A NEW ADMIN has logged in for the first time.

👤 Name: $name
📧 Email: $email
🕒 Time: ".date("d M Y, h:i A")."

If this was not authorized, please take action immediately.

– GECA Attendance System
";

        mail(
            $MASTER_ADMIN_EMAIL,
            $subject,
            $message,
            "From: security@geca.fun"
        );
    }

    // ✅ ADMIN SESSION
    $_SESSION['user_id'] = 0;
    $_SESSION['name']    = "Admin";
    $_SESSION['role']    = "admin";

    header("Location: admin/dashboard.php");
    exit;
}

/* ================= STUDENT LOGIN ================= */

$q = mysqli_query($conn,
    "SELECT * FROM students WHERE email='$email'"
);

$user = mysqli_fetch_assoc($q);

if (!$user) {
    header("Location: index.php?msg=Email not registered");
    exit;
}

if (!password_verify($pass, $user['password'])) {
    header("Location: index.php?msg=Incorrect password");
    exit;
}

/* 🔥 FIRST LOGIN CHECK (WELCOME MAIL) */
if ($user['last_login'] === NULL) {

    $subject = "🎉 Welcome to Smart Attendance System";
    $message = "
    <html>
    <body style='background:#0f0f10;color:#fff;font-family:Arial'>
      <div style='max-width:520px;margin:auto;
                  border:2px solid #e11d2f;
                  padding:20px;border-radius:10px'>
        <h2 style='color:#e11d2f'>Welcome, {$user['name']} 👋</h2>

        <p>You have successfully logged in to the
        <b>Smart Attendance System</b>.</p>

        <p>From now on you will:</p>
        <ul>
          <li>Receive daily class reminders</li>
          <li>View your assessments</li>
          <li>Track your attendance</li>
        </ul>

        <p><b>Website:</b> https://geca.fun</p>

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
}

/* UPDATE LAST LOGIN */
mysqli_query($conn,
    "UPDATE students SET last_login = NOW() WHERE id={$user['id']}"
);

/* STUDENT SESSION */
$_SESSION['user_id'] = $user['id'];
$_SESSION['name']    = $user['name'];
$_SESSION['role']    = "student";

header("Location: student/dashboard.php");
exit;
