<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

/* ===============================
   SUNDAY SKIP (0 = Sunday)
================================ */
if (date('w') == 0) {
    exit;
}

include "db.php";

/* ===============================
   ADMIN MAIL ON / OFF CHECK
================================ */
$settingQ = mysqli_query($conn, "SELECT mail_status FROM settings WHERE id=1");
$setting  = mysqli_fetch_assoc($settingQ);

if ($setting['mail_status'] === 'OFF') {
    exit;
}

/* ===============================
   HOLIDAY SKIP CHECK
================================ */
$today = date('Y-m-d');
$holiday = mysqli_query(
    $conn,
    "SELECT id FROM holidays WHERE holiday_date='$today'"
);

if (mysqli_num_rows($holiday) > 0) {
    exit;
}

/* ===============================
   AUTO ABSENT + ABSENT EMAIL
================================ */

// sirf login hue students
$absentQ = mysqli_query($conn, "
    SELECT id, name, email
    FROM students
    WHERE role='student'
    AND last_login IS NOT NULL
    AND id NOT IN (
        SELECT user_id FROM attendance WHERE date='$today'
    )
");

while ($s = mysqli_fetch_assoc($absentQ)) {

    // Absent mark (duplicate safe)
    mysqli_query($conn, "
        INSERT IGNORE INTO attendance (user_id, date, status)
        VALUES ({$s['id']}, '$today', 'Absent')
    ");

    // Absent email
    $absentSubject = "❌ Attendance Status – Absent";
    $absentMessage = "
Hello {$s['name']},

You have been marked ABSENT today.

If this is a mistake, please contact the Mechanical Department.

– GECA
";

    mail(
        $s['email'],
        $absentSubject,
        $absentMessage,
        "From: attendance@geca.fun"
    );
}

/* ===============================
   CLASS REMINDER EMAIL
================================ */

// sirf login hue students ko reminder
$result = mysqli_query(
    $conn,
    "SELECT name, email FROM students
     WHERE role='student'
     AND last_login IS NOT NULL"
);

while ($row = mysqli_fetch_assoc($result)) {

    $name  = $row['name'];
    $email = $row['email'];

    $subject = "⏰ Mechanical Class Reminder – 9:00 AM";

    $message = "
    <html>
    <body style='background:#0f0f10;color:#fff;font-family:Arial'>
      <div style='max-width:520px;margin:auto;
                  border:2px solid #e11d2f;
                  padding:20px;border-radius:10px'>
        <h2 style='color:#e11d2f'>⚙ Mechanical Class Reminder</h2>

        <p>Hello <b>$name</b>,</p>

        <p>Your <b>Mechanical Engineering</b> class will start at:</p>

        <h3 style='color:#ff3b4a'>⏰ 9:00 AM</h3>

        <p>Please be ready and mark your attendance on time.</p>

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
    $headers .= "From: attendance@geca.fun\r\n";

    mail($email, $subject, $message, $headers);
}

echo "Daily attendance + reminder emails processed successfully";
