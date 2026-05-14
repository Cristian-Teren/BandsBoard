<?php
session_start();
require 'connect.php';

$logged = $_SESSION['loggedin'] ?? false;
$user_id = $_SESSION['user_id'] ?? null;

if (!$logged || !$user_id) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $band_id = $_POST['band_id'] ?? null;
    $type = $_POST['type'] ?? null;
    $award_date = !empty($_POST['award_date']) ? $_POST['award_date'] : null;
    
    if (!$band_id || $type === null) {
        header("Location: managePrizes.php");
        exit;
    }

    $pdo = connectDB();

    // Verifica permessi
    $sql_check = "SELECT * FROM user_band_permissions WHERE user_id = :user_id AND band_id = :band_id";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->bindParam(':user_id', $user_id);
    $stmt_check->bindParam(':band_id', $band_id);
    $stmt_check->execute();
    
    if (!$stmt_check->fetch()) {
        die("Non hai i permessi per modificare questa band.");
    }

    // Nuovo prize_id
    $sql_max = "SELECT COALESCE(MAX(prize_id), 0) + 1 AS new_id FROM prize";
    $stmt_max = $pdo->query($sql_max);
    $new_id = $stmt_max->fetch(PDO::FETCH_ASSOC)['new_id'];

    // Insert prize
    $sql_insert = "INSERT INTO prize (prize_id, type, award_date) VALUES (:id, :type, :award_date)";
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->bindParam(':id', $new_id);
    $stmt_insert->bindParam(':type', $type, PDO::PARAM_INT);
    $stmt_insert->bindParam(':award_date', $award_date);
    
    if ($stmt_insert->execute()) {
        // Nuovo band_assets id
        $sql_max_ba = "SELECT COALESCE(MAX(id), 0) + 1 AS new_ba_id FROM band_assets";
        $stmt_max_ba = $pdo->query($sql_max_ba);
        $new_ba_id = $stmt_max_ba->fetch(PDO::FETCH_ASSOC)['new_ba_id'];

        // Insert band_assets
        $sql_link = "INSERT INTO band_assets (id, band_id, prize_id) VALUES (:id, :band_id, :prize_id)";
        $stmt_link = $pdo->prepare($sql_link);
        $stmt_link->bindParam(':id', $new_ba_id);
        $stmt_link->bindParam(':band_id', $band_id);
        $stmt_link->bindParam(':prize_id', $new_id);
        $stmt_link->execute();
    }
}

header("Location: managePrizes.php");
exit;
?>
