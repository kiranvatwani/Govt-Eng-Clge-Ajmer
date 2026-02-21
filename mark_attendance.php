
<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$id = $_SESSION['user_id'];
$status = $_POST['status'];

mysqli_query(
    $conn,
    "UPDATE students SET attendance='$status' WHERE id=$id"
);

header("Location: dashboard.php");
exit;
