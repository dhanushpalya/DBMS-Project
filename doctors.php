<?php
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");
if(!isset($_SESSION['login_user'])){
    header("Location: adminindex.html");
    exit;
}

$cities = mysqli_query($con,"SELECT * FROM cities ORDER BY City ASC");

if(isset($_POST['submit'])){
    $cityid = (int)$_POST['cityid'];
    $name = mysqli_real_escape_string($con,$_POST['dname']);
    $edu = mysqli_real_escape_string($con,$_POST['dedu']);
    $yrs = mysqli_real_escape_string($con,$_POST['yrs']);
    $hos = mysqli_real_escape_string($con,$_POST['hosaddr']);
    $num = mysqli_real_escape_string($con,$_POST['num']);
    $date = date("Y-m-d");

    $q = "INSERT INTO doctors (SNo,Name,DocEducation,YearsofExperience,HospitalAddr,ContactNumber,Date)
          VALUES ('$cityid','$name','$edu','$yrs','$hos','$num','$date')";

    if(mysqli_query($con,$q)){
        echo "<script>alert('Doctor added successfully');</script>";
    } else {
        echo "<script>alert('Failed to add doctor');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Doctor • Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        margin:0;
        font-family:'Poppins',sans-serif;
        background:linear-gradient(135deg,#d4f1ffd0,#f9ecffd0),
                    url('https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80')
                    center/cover no-repeat fixed;
        min-height:100vh;
        display:flex;
        justify-content:center;
        padding:40px;
    }

    .container {
        width:100%;
        max-width:850px;
        background:rgba(255,255,255,0.6);
        backdrop-filter:blur(14px);
        padding:40px 45px;
        border-radius:22px;
        box-shadow:0 20px 60px rgba(0,0,0,0.2);
    }

    h2 {
        text-align:center;
        font-size:2.2rem;
        margin-bottom:20px;
        color:#022b30;
    }

    label {
        font-weight:600;
        margin-top:16px;
        display:block;
    }

    input,select {
        width:100%;
        padding:12px;
        border-radius:14px;
        border:1px solid #ccc;
        margin-top:6px;
    }

    .btn {
        margin-top:25px;
        width:100%;
        padding:14px;
        border:none;
        border-radius:14px;
        background:linear-gradient(90deg,#7cfcc3,#8fe9ff);
        font-weight:700;
        font-size:1rem;
        cursor:pointer;
    }

    .btn:hover {
        transform:scale(1.03);
    }

    .back {
        margin-top:25px;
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
    <h2>Add New Doctor</h2>

    <form method="post">
        <label>Select City</label>
        <select name="cityid" required>
            <option value="">Select City</option>
            <?php while($c=mysqli_fetch_assoc($cities)) { ?>
                <option value="<?php echo $c['SNo']; ?>">
                    <?php echo htmlspecialchars($c['City']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Doctor Name</label>
        <input type="text" name="dname" required>

        <label>Education</label>
        <input type="text" name="dedu" required>

        <label>Years of Experience</label>
        <input type="text" name="yrs" required>

        <label>Hospital Address</label>
        <input type="text" name="hosaddr" required>

        <label>Contact Number</label>
        <input type="text" name="num" required>

        <button type="submit" class="btn" name="submit">Add Doctor</button>
    </form>

    <div class="back">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>

</div>
</body>
</html>
