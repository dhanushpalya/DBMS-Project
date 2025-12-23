<?php
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");
if(!isset($_SESSION['login_user'])){
    header("Location: adminindex.html");
    exit;
}

if(isset($_POST['submit'])){
    $country = mysqli_real_escape_string($con, $_POST['mcat']);
    $city = mysqli_real_escape_string($con, $_POST['cname']);
    $date = date("Y-m-d");

    $q = "INSERT INTO cities (Country, City, Date) VALUES ('$country','$city','$date')";
    if(mysqli_query($con,$q)){
        echo "<script>alert('City added successfully');</script>";
    } else {
        echo "<script>alert('Failed to add city');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add City • Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        margin:0;
        font-family:'Poppins',sans-serif;
        background:linear-gradient(135deg,#d0f1ffcc,#f5e4ffcc),
                    url('https://images.unsplash.com/photo-1526920929361-53c0cbbbfac0?auto=format&fit=crop&w=1600&q=80')
                    center/cover no-repeat fixed;
        min-height:100vh;
        display:flex;
        justify-content:center;
        padding:40px;
    }

    .container {
        width:100%;
        max-width:800px;
        background:rgba(255,255,255,0.55);
        backdrop-filter:blur(14px);
        border-radius:20px;
        padding:35px 40px;
        box-shadow:0 20px 60px rgba(0,0,0,0.2);
        animation:fadeIn .6s ease-out both;
    }

    @keyframes fadeIn {
        from{opacity:0; transform:translateY(16px);}
        to{opacity:1; transform:translateY(0);}
    }

    h2 {
        text-align:center;
        margin-bottom:20px;
        font-size:2rem;
        font-weight:700;
        color:#022b30;
    }

    label {
        font-weight:600;
        display:block;
        margin-top:14px;
    }

    input,select {
        width:100%;
        padding:12px;
        border-radius:14px;
        margin-top:6px;
        border:1px solid #ccc;
        font-size:.95rem;
    }

    .btn {
        margin-top:20px;
        padding:14px;
        width:100%;
        border:none;
        border-radius:14px;
        background:linear-gradient(90deg,#7cfcc3,#8fe9ff);
        font-weight:700;
        cursor:pointer;
        font-size:1rem;
        color:#022b30;
        box-shadow:0 12px 25px rgba(0,0,0,0.15);
    }

    .btn:hover {
        transform:scale(1.03);
    }

    .back {
        margin-top:20px;
        text-align:center;
    }

    .back a {
        color:#022b30;
        font-weight:600;
        text-decoration:none;
    }
</style>
</head>

<body>
<div class="container">
    <h2>Add New City</h2>

    <form action="" method="post">
        <label>Select Country</label>
        <select name="mcat" required>
            <option value="">Select</option>
            <option value="1">India</option>
        </select>

        <label>City Name</label>
        <input type="text" name="cname" required>

        <button class="btn" name="submit">Add City</button>
    </form>

    <div class="back">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
