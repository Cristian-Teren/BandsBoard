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
    $name = $_POST['name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $nickname = $_POST['nickname'] ?? '';
    $role = $_POST['role'] ?? '';
    $bday = !empty($_POST['bday']) ? $_POST['bday'] : null;
    $debut = !empty($_POST['debut']) ? $_POST['debut'] : null;
    
    if (!$band_id || $name === '') {
        header("Location: BandPage.php");
        exit;
    }

    $pdo = connectDB();

    // 1. Verifica che l'utente abbia i permessi per questa band
    $sql_check = "SELECT * FROM user_band_permissions WHERE user_id = :user_id AND band_id = :band_id";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->bindParam(':user_id', $user_id);
    $stmt_check->bindParam(':band_id', $band_id);
    $stmt_check->execute();
    
    if (!$stmt_check->fetch()) {
        die("Non hai i permessi per modificare questa band.");
    }

    // 2. Calcola il nuovo member_id (visto che manca auto_increment)
    $sql_max = "SELECT COALESCE(MAX(member_id), 0) + 1 AS new_id FROM member";
    $stmt_max = $pdo->query($sql_max);
    $new_id = $stmt_max->fetch(PDO::FETCH_ASSOC)['new_id'];

    // 3. Inserisci in member
    $sql_insert = "INSERT INTO member (member_id, name, surname, nickname, role, bday, debut) 
                   VALUES (:id, :name, :surname, :nickname, :role, :bday, :debut)";
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->bindParam(':id', $new_id);
    $stmt_insert->bindParam(':name', $name);
    $stmt_insert->bindParam(':surname', $surname);
    $stmt_insert->bindParam(':nickname', $nickname);
    $stmt_insert->bindParam(':role', $role);
    $stmt_insert->bindParam(':bday', $bday);
    $stmt_insert->bindParam(':debut', $debut);
    
    if ($stmt_insert->execute()) {
        // 4. Calcola il nuovo id per band_assets
        $sql_max_ba = "SELECT COALESCE(MAX(id), 0) + 1 AS new_ba_id FROM band_assets";
        $stmt_max_ba = $pdo->query($sql_max_ba);
        $new_ba_id = $stmt_max_ba->fetch(PDO::FETCH_ASSOC)['new_ba_id'];

        // 5. Inserisci in band_assets
        $sql_link = "INSERT INTO band_assets (id, band_id, member_id) VALUES (:id, :band_id, :member_id)";
        $stmt_link = $pdo->prepare($sql_link);
        $stmt_link->bindParam(':id', $new_ba_id);
        $stmt_link->bindParam(':band_id', $band_id);
        $stmt_link->bindParam(':member_id', $new_id);
        $stmt_link->execute();
    }
}

$redirect = $_POST['redirect'] ?? "BandPage.php";
header("Location: " . $redirect);
exit;
?>
