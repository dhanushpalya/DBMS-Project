<?php
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");

if (!isset($_SESSION['login_user'])) {
    header("Location: adminindex.html");
    exit;
}

$admin = $_SESSION['login_user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard • HealRoot</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 40px;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #c8e6f5cc, #e7d4f5bb),
            url('https://images.unsplash.com/photo-1506784365847-bbad939e9335?auto=format&fit=crop&w=1600&q=80')
            center/cover no-repeat fixed;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .admin-container {
        width: 100%;
        max-width: 900px;
        background: rgba(255,255,255,0.55);
        backdrop-filter: blur(14px);
        border-radius: 22px;
        padding: 40px 50px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        animation: fadeIn .6s ease-out both;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    h1 {
        text-align: center;
        font-size: 2.3rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: #022b30;
    }

    .welcome {
        text-align: center;
        font-size: 1rem;
        opacity: 0.75;
        margin-bottom: 35px;
        color: #03363f;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 22px;
    }

    .menu-box {
        background: white;
        padding: 25px 20px;
        border-radius: 16px;
        text-align: center;
        font-size: 1.1rem;
        font-weight: 600;
        color: #02424d;
        box-shadow: 0 10px 28px rgba(0,0,0,0.12);
        transition: .25s ease;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }

    .menu-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 38px rgba(0,0,0,0.18);
    }

    .logout-area {
        margin-top: 35px;
        text-align: center;
    }

    .logout-btn {
        color: #ff4f4f;
        text-decoration: none;
        font-weight: 700;
        font-size: .95rem;
    }
</style>
</head>

<body>

<div class="admin-container">

    <h1>Admin Control Panel</h1>
    <p class="welcome">Welcome, <b><?php echo htmlspecialchars($admin); ?></b> 🌿</p>

    <div class="menu-grid">
        <a href="city.php" class="menu-box">➕ Add City</a>
        <a href="doctors.php" class="menu-box">👨‍⚕️ Add Doctor</a>
        <a href="viewprofile.php" class="menu-box">👤 View Profile</a>
        <a href="viewcity.php" class="menu-box">🏙 View Cities (User Mode)</a>
    </div>

    <div class="logout-area">
        <a href="index.html" class="logout-btn">Logout</a>
    </div>

</div>

</body>
</html>
