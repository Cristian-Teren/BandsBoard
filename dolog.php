<?php
require 'connect.php';
session_start();

$username = $_POST['username'] ?? "";
$password = $_POST['password'] ?? "";

if ($username === "" || $password === "") {
    header("Location: login.php?error=1");
    exit;
}

$pdo = connectDB();

$sql = "SELECT id, password FROM users WHERE username = :username";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':username', $username);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['user_id'] = $user['id'];

    header("Location: choice.php");
    exit;

} else {

    header("Location: login.php?error=1");
    exit;
}
?>