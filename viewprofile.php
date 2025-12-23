<?php
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");

if(!isset($_SESSION['login_user'])){
    header("Location: adminindex.html");
    exit;
}

$profile = mysqli_query($con, "SELECT * FROM admin LIMIT 1");
$admin = mysqli_fetch_assoc($profile);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Profile • HealRoot</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        margin:0;
        font-family:'Poppins',sans-serif;
        background:linear-gradient(135deg,#d2eff8cc,#eedcffcc),
                    url('https://images.unsplash.com/photo-1505678261036-a3fcc5e884ee?auto=format&fit=crop&w=1600&q=80')
                    center/cover no-repeat fixed;
        min-height:100vh;
        display:flex;
        justify-content:center;
        padding:40px;
    }

    .profile-box {
        width:100%;
        max-width:700px;
        background:rgba(255,255,255,0.6);
        padding:40px 50px;
        border-radius:22px;
        backdrop-filter:blur(16px);
        box-shadow:0 20px 60px rgba(0,0,0,0.2);
    }

    h2 {
        text-align:center;
        font-size:2.2rem;
        font-weight:700;
        margin-bottom:30px;
        color:#022b30;
    }

    .info {
        margin:15px 0;
        font-size:1.1rem;
        color:#02353f;
        padding:14px;
        background:white;
        border-radius:14px;
        box-shadow:0 8px 20px rgba(0,0,0,0.12);
    }

    .back {
        margin-top:30px;
        text-align:center;
    }

    .back a {
        text-decoration:none;
        font-weight:700;
        color:#022b30;
    }
</style>
</head>

<body>
<div class="profile-box">
    <h2>Admin Profile</h2>

    <div class="info"><b>Name:</b> <?php echo htmlspecialchars($admin['Name']); ?></div>
    <div class="info"><b>Email:</b> <?php echo htmlspecialchars($admin['Email']); ?></div>

    <div class="back"><a href="dashboard.php">⬅ Back to Dashboard</a></div>
</div>
</body>
</html>
