<?php
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");

if (!isset($_SESSION['ID'])) {
    echo "not_logged_in";
    exit;
}

$content = mysqli_real_escape_string($con, $_POST['content']);
$uid = $_SESSION['ID'];

$q = "UPDATE user SET messages='$content' WHERE ID='$uid'";
echo mysqli_query($con, $q) ? "success" : "fail";
?>
