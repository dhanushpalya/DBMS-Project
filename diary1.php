<?php
session_start();
$con = mysqli_connect("localhost","root","","mentalhealthsystem");

if (!isset($_SESSION['ID'])) {
    header("Location: diaryindex.php");
    exit;
}

$uid = $_SESSION['ID'];

$q = mysqli_query($con, "SELECT messages FROM user WHERE ID='$uid'");
$row = mysqli_fetch_assoc($q);
$message = $row['messages'];
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<textarea id="text"><?php echo htmlspecialchars($message); ?></textarea>

<script src="jquery.min.js"></script>
<script>
document.getElementById("text").addEventListener("input", function () {
    $.post("updateText.php", {content: this.value});
});
</script>
</body>
</html>
