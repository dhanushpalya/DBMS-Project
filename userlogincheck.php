<?php
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");

if (!$con) { die("DB Error"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($con, $_POST['unamev']);
    $pwd  = $_POST['passv'];

    $q = mysqli_query($con, "SELECT * FROM user WHERE Username='$name' LIMIT 1");

    if (mysqli_num_rows($q) == 0) {
        echo "<script>alert('Username not found');window.location='userlogin.html';</script>";
        exit;
    }

    $row = mysqli_fetch_assoc($q);
    $hash = $row['Password'];

    // FIXED: verify password (hash or plaintext)
    if (password_verify($pwd, $hash) || $pwd === $hash) {
        $_SESSION['ID'] = $row['ID'];
        $_SESSION['login_user'] = $row['Username'];
        header("Location: viewcity.php");
        exit;
    } else {
        echo "<script>alert('Incorrect password');window.location='userlogin.html';</script>";
        exit;
    }
}
?>
