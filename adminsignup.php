<?php
session_start();
$con=mysqli_connect("localhost","root","","mentalhealthsystem");

if(isset($_POST['login']))
{
    // YOUR ADMIN LOGIN FORM USES unamev and passv
    $name=mysqli_real_escape_string($con,$_POST['unamev']);
    $pwd=mysqli_real_escape_string($con,$_POST['passv']);

    // Compare plain text password (your DB uses plain text)
    $query=mysqli_query($con,"SELECT * FROM admin WHERE Name='$name' AND Password='$pwd'");
    
    if(mysqli_num_rows($query) > 0)
    {
        $fetchdata=mysqli_fetch_assoc($query);

        $_SESSION['login_user']=$fetchdata['Name'];

        header('Location:dashboard.php');
        exit;
    }
    else
    {
        echo "<script>alert('Invalid Login Details. Please Try Again!');window.location.href='adminindex.html';</script>";
        exit;
    }
}
?>
