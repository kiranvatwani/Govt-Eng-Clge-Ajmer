<?php
include "db.php";
session_start();

if ($_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

if (isset($_POST['toggle'])) {
    $val = $_POST['toggle'];
    mysqli_query($conn,"UPDATE settings SET mail_status='$val' WHERE id=1");
}

$st = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT mail_status FROM settings WHERE id=1")
);
?>

<h2>Admin Control</h2>
<p>Mail Status: <b><?php echo $st['mail_status']; ?></b></p>

<form method="POST">
  <button name="toggle" value="ON">Mail ON</button>
  <button name="toggle" value="OFF">Mail OFF</button>
</form>
