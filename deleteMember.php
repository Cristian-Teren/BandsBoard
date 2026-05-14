<?php
session_start();
require 'connect.php';

$logged = $_SESSION['loggedin'] ?? false;
$user_id = $_SESSION['user_id'] ?? null;

if (!$logged || !$user_id) {
    header("Location: login.php");
    exit;
}

$member_id = $_GET['id'] ?? null;

if ($member_id) {
    $pdo = connectDB();

    // 1. Verifica che il membro appartenga a una band dell'utente
    $sql_check = "SELECT ba.band_id 
                  FROM band_assets ba 
                  JOIN user_band_permissions ubp ON ba.band_id = ubp.band_id 
                  WHERE ba.member_id = :member_id AND ubp.user_id = :user_id";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->bindParam(':member_id', $member_id);
    $stmt_check->bindParam(':user_id', $user_id);
    $stmt_check->execute();
    
    if ($stmt_check->fetch()) {
        // L'utente ha i permessi, procediamo con l'eliminazione
        // Prima eliminiamo il collegamento in band_assets
        $sql_del_ba = "DELETE FROM band_assets WHERE member_id = :member_id";
        $stmt_del_ba = $pdo->prepare($sql_del_ba);
        $stmt_del_ba->bindParam(':member_id', $member_id);
        $stmt_del_ba->execute();
        
        // Poi eliminiamo il membro in member
        $sql_del_m = "DELETE FROM member WHERE member_id = :member_id";
        $stmt_del_m = $pdo->prepare($sql_del_m);
        $stmt_del_m->bindParam(':member_id', $member_id);
        $stmt_del_m->execute();
    }
}

$redirect = $_SERVER['HTTP_REFERER'] ?? "manageMembers.php";
header("Location: " . $redirect);
exit;
?>
