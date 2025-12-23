<?php
// ----------------- BACKEND SIGNUP LOGIC -----------------
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($con, $_POST['uname']);
    $gender   = mysqli_real_escape_string($con, $_POST['gender']);
    $city     = mysqli_real_escape_string($con, $_POST['city']);
    $email    = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    if ($username == "" || $email == "" || $password == "") {
        echo "<script>alert('Please fill all required fields.');</script>";
    } else {

        // Check duplicate username or email
        $check = mysqli_query($con, "SELECT * FROM user WHERE Username='$username' OR Email='$email' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Username or Email already exists');</script>";
        } else {

            // Allow both hashed and plain passwords (since SQL has plain passwords)
            $storedPassword = $password; // Store as plain (or switch to password_hash later)

            $q = "INSERT INTO user (Username, Gender, City, Email, Password) 
                  VALUES ('$username', '$gender', '$city', '$email', '$storedPassword')";
            
            if (mysqli_query($con, $q)) {
                echo "<script>alert('Signup Successful! Please login.'); window.location='userlogin.html';</script>";
                exit;
            } else {
                echo "<script>alert('Signup Failed! Try again.');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HealRoot • Create Your Account</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(140deg, #b7e8f7dd, #e1bee7dd),
                    url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=80')
                    center/cover no-repeat fixed;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .signup-container {
        width: 100%;
        max-width: 480px;
        background: rgba(255,255,255,0.55);
        backdrop-filter: blur(15px);
        padding: 35px 40px;
        border-radius: 20px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        animation: fadeIn .6s ease-out both;
    }

    @keyframes fadeIn {
        from { opacity:0; transform:translateY(18px); }
        to   { opacity:1; transform:translateY(0); }
    }

    h1 {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        color: #042a2b;
        margin-bottom: 10px;
    }

    p.subtitle {
        text-align: center;
        opacity: 0.75;
        font-size: .95rem;
        margin-bottom: 25px;
    }

    label {
        font-size: .9rem;
        color: #333;
        font-weight: 600;
        display: block;
        margin: 6px 0 4px;
    }

    input, select {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #ccc;
        font-size: .95rem;
        margin-bottom: 15px;
        transition: .2s;
    }

    input:focus, select:focus {
        outline: none;
        border-color: #8fe9ff;
        box-shadow: 0 0 6px rgba(143,233,255,.5);
    }

    .btn {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(90deg, #7cfcc3, #8fe9ff);
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 10px;
        color: #042a2b;
        box-shadow: 0 12px 25px rgba(0,0,0,.15);
        transition: .3s ease;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 35px rgba(0,0,0,.2);
    }

    .tc-link {
        text-align: center;
        display: block;
        margin-top: 18px;
        font-size: .85rem;
        color: #07445f;
        cursor: pointer;
        text-decoration: underline;
    }

    .login-link {
        margin-top: 20px;
        text-align: center;
        font-size: .9rem;
    }

    .login-link a {
        color: #042a2b;
        font-weight: 600;
        text-decoration: none;
    }

    /* -- Terms Modal -- */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.4);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 10;
    }

    .modal {
        width: 90%;
        max-width: 580px;
        background: white;
        padding: 25px 30px;
        border-radius: 18px;
        box-shadow: 0 20px 50px rgba(0,0,0,.25);
        animation: pop .4s ease-out;
    }

    @keyframes pop {
        from { transform: scale(.8); opacity:0; }
        to   { transform: scale(1); opacity:1; }
    }

    .modal h2 {
        margin: 0 0 12px;
        font-size: 1.4rem;
    }

    .modal p {
        font-size: .9rem;
        color: #333;
        line-height: 1.45;
        margin-bottom: 12px;
    }

    .close-btn {
        margin-top: 12px;
        padding: 10px 18px;
        background: #eee;
        border-radius: 10px;
        cursor: pointer;
        border: none;
        font-size: .9rem;
        transition: .2s;
    }

    .close-btn:hover {
        background: #ddd;
    }
</style>
</head>

<body>

<div class="signup-container">

    <h1>Create Account</h1>
    <p class="subtitle">Join HealRoot and begin your journey to emotional wellness 🌿</p>

    <form method="post" action="">
        <label>Full Name</label>
        <input type="text" name="uname" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>City</label>
        <input type="text" name="city" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn" name="submit">Create Account</button>
    </form>

    <span class="tc-link" onclick="openTerms()">View Terms & Conditions</span>

    <div class="login-link">
        Already have an account? <a href="userlogin.html">Login</a>
    </div>

</div>

<!-- TERMS & CONDITIONS MODAL -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <h2>Terms & Conditions</h2>
        <p>By creating an account on HealRoot, you agree to use the platform responsibly and for wellness purposes only.</p>
        <p>Your personal data will not be shared with third parties, except where required by law.</p>
        <p>You must not misuse or spread any harmful information through this platform.</p>
        <p>HealRoot provides wellness guidance but does not replace professional medical diagnosis.</p>

        <button class="close-btn" onclick="closeTerms()">Close</button>
    </div>
</div>

<script>
function openTerms() {
    document.getElementById("modalOverlay").style.display = "flex";
}

function closeTerms() {
    document.getElementById("modalOverlay").style.display = "none";
}
</script>

</body>
</html>
