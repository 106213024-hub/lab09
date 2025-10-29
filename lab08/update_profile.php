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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_email'])) {
    $newEmail = $_POST['new_email'];
    $username = $_SESSION['username'];

    $sql = "UPDATE user SET email = '$newEmail' WHERE username = '$username'";
    mysqli_query($conn, $sql);
}

header("Location: profile.php");
exit();

?>