<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "mentalhealthsystem");
if (!isset($_SESSION['login_user'])) {
    header("Location: userlogin.html");
    exit;
}

$result = mysqli_query($con, "SELECT * FROM cities ORDER BY City ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Find Mental Health Specialists • HealRoot</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #b7e8f7dd, #e1bee7dd),
            url('https://images.unsplash.com/photo-1506748686214-e9df14d4d9d0?auto=format&fit=crop&w=1600&q=80')
            center/cover no-repeat fixed;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
        color: #042a2b;
    }

    .glass-box {
        width: 100%;
        max-width: 850px;
        background: rgba(255,255,255,0.5);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 30px 40px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        animation: fadeIn .6s ease-out both;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        font-size: 2.2rem;
        text-align: center;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .welcome {
        text-align: center;
        font-size: 1rem;
        opacity: 0.8;
        margin-bottom: 30px;
    }

    .city-list {
        display: grid;
        gap: 18px;
        grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    }

    .city-card {
        background: white;
        padding: 18px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transition: .3s ease;
        font-weight: 600;
    }

    .city-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }

    .view-btn {
        display: inline-block;
        margin-top: 10px;
        padding: 10px 18px;
        background: linear-gradient(90deg, #7cfcc3, #8fe9ff);
        color: #042a2b;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
    }

    .actions {
        margin-top: 35px;
        text-align: center;
    }

    .action-btn {
        display: inline-block;
        margin: 12px;
        padding: 14px 28px;
        font-size: 1rem;
        background: white;
        border-radius: 30px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 10px 22px rgba(0,0,0,0.12);
        color: #042a2b;
        transition: .3s ease;
    }

    .action-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(0,0,0,0.18);
    }

    .logout {
        text-align: center;
        margin-top: 20px;
    }

    .logout a {
        color: #ff4f4f;
        font-weight: 600;
        text-decoration: none;
        font-size: 0.9rem;
    }
</style>
</head>

<body>

<div class="glass-box">

    <h1>Find Mental Health Specialists</h1>
    <p class="welcome">Welcome, <b><?php echo htmlspecialchars($_SESSION['login_user']); ?></b> 🌿</p>

    <div class="city-list">
        <?php while ($city = mysqli_fetch_assoc($result)) : ?>
            <div class="city-card">
                <?php echo htmlspecialchars($city['City']); ?><br>
                <a class="view-btn" href="viewdoc.php?cid=<?php echo $city['SNo']; ?>">
                    View Doctors
                </a>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="actions">
        <a href="quiz1.html" class="action-btn">🧠 Take Wellness Quiz</a>
        <a href="breathe.html" class="action-btn">🌬 Calming Techniques</a>
    </div>

    <div class="logout">
        <a href="index.html">Logout</a>
    </div>

</div>

</body>
</html>
