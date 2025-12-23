<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "mentalhealthsystem");

if (!isset($_SESSION['login_user'])) {
    header("Location: userlogin.html");
    exit;
}

$id = isset($_GET['cid']) ? (int)$_GET['cid'] : 0;
$q = mysqli_query($con, "SELECT * FROM doctors WHERE SNo = $id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctors in Your City • HealRoot</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #d7efffdd, #f5e3ffdd),
            url('https://images.unsplash.com/photo-1579154203451-0d4e7c1d79f9?auto=format&fit=crop&w=1600&q=80')
            center/cover no-repeat fixed;
        min-height: 100vh;
        padding: 40px 20px;
        color: #042a2b;
        display: flex;
        justify-content: center;
    }

    .container {
        width: 100%;
        max-width: 950px;
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(14px);
        border-radius: 22px;
        padding: 35px 40px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        animation: fadeIn .6s ease-out both;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        text-align: center;
        font-size: 2.3rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: #042a2b;
    }

    .subtitle {
        text-align: center;
        opacity: 0.8;
        font-size: 1rem;
        margin-bottom: 30px;
    }

    .doctor-list {
        display: grid;
        gap: 25px;
        grid-template-columns: repeat(auto-fit, minmax(260px,1fr));
    }

    .doc-card {
        background: white;
        padding: 18px 22px;
        border-radius: 16px;
        box-shadow: 0 10px 28px rgba(0,0,0,0.12);
        transition: .25s ease;
        position: relative;
    }

    .doc-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 38px rgba(0,0,0,0.18);
    }

    .doc-name {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .doc-field {
        font-size: .95rem;
        color: #555;
        margin-bottom: 10px;
    }

    .info-row {
        margin: 4px 0;
        font-size: .90rem;
        color: #444;
    }

    .tag {
        display: inline-block;
        background: #e0f8ff;
        color: #0277bd;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: .75rem;
        margin-top: 8px;
        font-weight: 600;
    }

    .actions {
        margin-top: 40px;
        text-align: center;
    }

    .action-btn {
        display: inline-block;
        padding: 14px 28px;
        background: white;
        border-radius: 30px;
        font-weight: 700;
        text-decoration: none;
        color: #042a2b;
        margin: 10px;
        box-shadow: 0 10px 22px rgba(0,0,0,0.12);
        transition: .3s ease;
    }

    .action-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(0,0,0,0.18);
    }

    .logout {
        text-align: center;
        margin-top: 15px;
    }

    .logout a {
        color: #ff4f4f;
        text-decoration: none;
        font-weight: 600;
        font-size: .9rem;
    }
</style>
</head>

<body>

<div class="container">

    <h1>Available Mental Health Specialists</h1>
    <p class="subtitle">Your city’s trusted professionals, ready to support your wellbeing 🌿</p>

    <div class="doctor-list">

        <?php while ($doc = mysqli_fetch_assoc($q)) : ?>
            <div class="doc-card">
                <div class="doc-name"><?php echo htmlspecialchars($doc['Name']); ?></div>
                <div class="doc-field"><?php echo htmlspecialchars($doc['DocEducation']); ?></div>

                <div class="info-row"><b>Experience:</b> <?php echo htmlspecialchars($doc['YearsofExperience']); ?> years</div>
                <div class="info-row"><b>Hospital:</b> <?php echo htmlspecialchars($doc['HospitalAddr']); ?></div>
                <div class="info-row"><b>Contact:</b> <?php echo htmlspecialchars($doc['ContactNumber']); ?></div>

                <div class="tag">Verified Specialist</div>
            </div>
        <?php endwhile; ?>

    </div>

    <div class="actions">
        <a href="viewcity.php" class="action-btn">⬅ Back to Cities</a>
        <a href="quiz1.html" class="action-btn">🧠 Take Wellness Quiz</a>
        <a href="breathe.html" class="action-btn">🌬 Calming Techniques</a>
    </div>

    <div class="logout">
        <a href="index.html">Logout</a>
    </div>

</div>

</body>
</html>
