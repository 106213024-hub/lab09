<?php
session_start();
require_once("settings.php");
$conn = mysqli_connect($hostname, $username, $password, $sql_db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT email FROM user WHERE username = '$username'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$currentEmail = $row['email'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
    <p>Your current email: <strong><?php echo htmlspecialchars($currentEmail); ?></strong></p>

    <form action="update_profile.php" method="post">
        <label for="new_email">Change Email:</label>
        <input type="text" name="new_email" id="new_email" required>
        <button type="submit">Update Email</button>
    </form>

    <form method="post" action="logout.php">
        <button type="submit">Log Out</button>
    </form>

    <?php include_once('footer.inc'); ?>
</body>
</html>