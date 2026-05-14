<?php
session_start();
require 'connect.php';

$logged = $_SESSION['loggedin'] ?? false;
$user_id = $_SESSION['user_id'] ?? null;

if (!$logged || !$user_id) {
    header("Location: login.php");
    exit;
}

$prize_id = $_GET['id'] ?? null;

if ($prize_id) {
    $pdo = connectDB();

    // Verifica permessi
    $sql_check = "SELECT ba.band_id 
                  FROM band_assets ba 
                  JOIN user_band_permissions ubp ON ba.band_id = ubp.band_id 
                  WHERE ba.prize_id = :prize_id AND ubp.user_id = :user_id";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->bindParam(':prize_id', $prize_id);
    $stmt_check->bindParam(':user_id', $user_id);
    $stmt_check->execute();
    
    if ($stmt_check->fetch()) {
        $sql_del_ba = "DELETE FROM band_assets WHERE prize_id = :prize_id";
        $stmt_del_ba = $pdo->prepare($sql_del_ba);
        $stmt_del_ba->bindParam(':prize_id', $prize_id);
        $stmt_del_ba->execute();
        
        $sql_del_p = "DELETE FROM prize WHERE prize_id = :prize_id";
        $stmt_del_p = $pdo->prepare($sql_del_p);
        $stmt_del_p->bindParam(':prize_id', $prize_id);
        $stmt_del_p->execute();
    }
}

header("Location: managePrizes.php");
exit;
?>
