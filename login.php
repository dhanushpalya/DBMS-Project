<?php
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");
if (!$con) { die("DB Error"); }

// Accept both name types (uname or unamev)
$uname = $_POST['uname'] ?? $_POST['unamev'] ?? "";
$pass  = $_POST['pass']  ?? $_POST['passv']  ?? "";

$q = mysqli_query($con, "SELECT * FROM admin WHERE Name='$uname' LIMIT 1");

if (mysqli_num_rows($q) == 0) {
    echo "<script>alert('Admin not found');window.location='adminindex.html';</script>";
    exit;
}

$row = mysqli_fetch_assoc($q);
$stored = $row['Password'];

// Admin password is plain inside your SQL → allow plain match
if ($pass === $stored || password_verify($pass, $stored)) {
    $_SESSION['login_user'] = $row['Name'];
    header("Location: dashboard.php");
    exit;
}

echo "<script>alert('Incorrect password');window.location='adminindex.html';</script>";
?>
