<?php
$conn = mysqli_connect(
    "localhost",              // ✅ ONLY localhost
    "u700218497_Tisha",
    "Tishu9571",
    "u700218497_attendance_app"
);

if (!$conn) {
    die("DB Error: " . mysqli_connect_error());
}
