<?php
session_start();
require_once("settings.php");

$conn = mysqli_connect($hostname, $username, $password, $sql_db);

// Get user input
$username = trim($_POST['username']);
$password = trim($_POST['password']);

// Simple query to check credentials
$query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($user) {
  $_SESSION['username'] = $user['username'];
  $_SESSION['email'] = $user['email'];
  header("Location: profile.php");
  mysqli_close($conn);
  exit();
} else {
  echo "❌ Incorrect username or password.";
  mysqli_close($conn);
}
?>
  