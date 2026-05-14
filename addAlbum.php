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
    $title = $_POST['title'] ?? '';
    $icon = $_POST['icon'] ?? '';
    
    if (!$band_id || $title === '') {
        header("Location: manageAlbums.php");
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

    // Nuovo album_id
    $sql_max = "SELECT COALESCE(MAX(album_id), 0) + 1 AS new_id FROM album";
    $stmt_max = $pdo->query($sql_max);
    $new_id = $stmt_max->fetch(PDO::FETCH_ASSOC)['new_id'];

    // Insert album
    $sql_insert = "INSERT INTO album (album_id, title, icon) VALUES (:id, :title, :icon)";
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->bindParam(':id', $new_id);
    $stmt_insert->bindParam(':title', $title);
    $stmt_insert->bindParam(':icon', $icon);
    
    if ($stmt_insert->execute()) {
        // Nuovo band_assets id
        $sql_max_ba = "SELECT COALESCE(MAX(id), 0) + 1 AS new_ba_id FROM band_assets";
        $stmt_max_ba = $pdo->query($sql_max_ba);
        $new_ba_id = $stmt_max_ba->fetch(PDO::FETCH_ASSOC)['new_ba_id'];

        // Insert band_assets
        $sql_link = "INSERT INTO band_assets (id, band_id, album_id) VALUES (:id, :band_id, :album_id)";
        $stmt_link = $pdo->prepare($sql_link);
        $stmt_link->bindParam(':id', $new_ba_id);
        $stmt_link->bindParam(':band_id', $band_id);
        $stmt_link->bindParam(':album_id', $new_id);
        $stmt_link->execute();
    }
}

header("Location: manageAlbums.php");
exit;
?>
