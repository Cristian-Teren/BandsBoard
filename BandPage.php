<?php
session_start();
require 'connect.php';

$logged = $_SESSION['loggedin'] ?? false;
$user_id = $_SESSION['user_id'] ?? null;

if (!$logged || !$user_id) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'theme-default';
$pdo = connectDB();

// 1. Controlliamo se l'utente ha già una band
$sql_check = "SELECT b.* FROM band b JOIN user_band_permissions ubp ON b.id = ubp.band_id WHERE ubp.user_id = :user_id";
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->bindParam(':user_id', $user_id);
$stmt_check->execute();
$band = $stmt_check->fetch(PDO::FETCH_ASSOC);

// 2. Gestione del salvataggio dati (Creazione o Modifica)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $year = $_POST['year'] ?? '';
    $isGroup = $_POST['isGroup'] ?? 1;

    if ($band) {
        // UPDATE
        $sql_update = "UPDATE band SET name = :name, genre = :genre, year = :year, isGroup = :isGroup WHERE id = :id";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->bindParam(':name', $name);
        $stmt_update->bindParam(':genre', $genre);
        $stmt_update->bindParam(':year', $year);
        $stmt_update->bindParam(':isGroup', $isGroup, PDO::PARAM_INT);
        $stmt_update->bindParam(':id', $band['id']);
        
        if ($stmt_update->execute()) {
            $msg = "Profilo aggiornato con successo!";
            // Ricarica dati
            $stmt_check->execute();
            $band = $stmt_check->fetch(PDO::FETCH_ASSOC);
        } else {
            $msg = "Errore durante l'aggiornamento.";
        }
    } else {
        // INSERT
        $sql_insert = "INSERT INTO band (name, genre, year, isGroup) VALUES (:name, :genre, :year, :isGroup)";
        $stmt_insert = $pdo->prepare($sql_insert);
        $stmt_insert->bindParam(':name', $name);
        $stmt_insert->bindParam(':genre', $genre);
        $stmt_insert->bindParam(':year', $year);
        $stmt_insert->bindParam(':isGroup', $isGroup, PDO::PARAM_INT);
        
        if ($stmt_insert->execute()) {
            $new_band_id = $pdo->lastInsertId();
            
            // Link band to user
            $sql_link = "INSERT INTO user_band_permissions (user_id, band_id) VALUES (:user_id, :band_id)";
            $stmt_link = $pdo->prepare($sql_link);
            $stmt_link->bindParam(':user_id', $user_id);
            $stmt_link->bindParam(':band_id', $new_band_id);
            $stmt_link->execute();
            
            $msg = "Band creata con successo!";
            // Ricarica dati
            $stmt_check->execute();
            $band = $stmt_check->fetch(PDO::FETCH_ASSOC);
        } else {
            $msg = "Errore durante la creazione della band.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Band - BandBoard</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>
        .form-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }
        .form-container input[type="text"], .form-container select {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: 'Poppins', sans-serif;
            width: 95%;
        }
        .form-container label {
            text-align: left;
            font-weight: bold;
            margin-bottom: -10px;
        }
        .msg {
            color: #28a745;
            font-weight: bold;
            margin-bottom: 15px;
        }
        /* Home in alto a sinistra */
        #home-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            background: rgba(0,0,0,0.7);
            color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            font-size: 20px;
            text-decoration: none;
            z-index: 1000;
            transition: 0.3s;
        }
        #home-btn:hover { background: #8b1e3f; }
        
        /* View in alto a sinistra, di fianco alla home */
        #view-btn {
            position: fixed;
            top: 20px;
            left: 70px;
            width: 40px;
            height: 40px;
            background: rgba(0,0,0,0.7);
            color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            font-size: 20px;
            text-decoration: none;
            z-index: 1000;
            transition: 0.3s;
        }
        #view-btn:hover { background: #8b1e3f; }
    </style>
</head>
<body class="<?= htmlspecialchars($theme) ?>">

    <div class="line first"></div>
    <div class="line second"></div>

    <div class="card" style="text-align: center;">
        <div class="side-text">BAND MANAGEMENT</div>

        <div class="title">
            Band<span>Profile</span>
        </div>

        <div class="desc">
            <?php if ($band): ?>
                Modifica i dati della tua band.
            <?php else: ?>
                Non hai ancora una band. Creala ora!
            <?php endif; ?>
        </div>

        <?php if ($msg): ?>
            <p class="msg"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <form method="POST" class="form-container">
            <label>Nome:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($band['name'] ?? '') ?>" required>

            <label>Genere:</label>
            <select name="genre" required>
                <?php 
                $genres = ["Heavy Metal", "Alternative Rock", "Pop", "Pop Rock", "Soul/Pop", "Indie Rock", "Funk", "Electropop"];
                $current_genre = $band['genre'] ?? '';
                foreach ($genres as $g) {
                    $sel = ($g === $current_genre) ? "selected" : "";
                    echo "<option value=\"$g\" $sel>$g</option>";
                }
                ?>
            </select>

            <label>Anno di formazione:</label>
            <input type="text" name="year" value="<?= htmlspecialchars($band['year'] ?? '') ?>" required>

            <label>Tipo:</label>
            <select name="isGroup">
                <option value="1" <?= (isset($band['isGroup']) && $band['isGroup'] == 1) ? 'selected' : '' ?>>Band (Gruppo)</option>
                <option value="0" <?= (isset($band['isGroup']) && $band['isGroup'] == 0) ? 'selected' : '' ?>>Cantante Singolo</option>
            </select>

            <button type="submit" class="btn"><?= $band ? "Aggiorna" : "Crea Band" ?></button>
            <?php if ($band): ?>
                <a href="manageMembers.php" class="btn" style="background: transparent; color: #8b1e3f; text-align: center; display: block; margin-top: 5px;">Gestisci Formazione / Membri</a>
                <a href="manageAlbums.php" class="btn" style="background: transparent; color: #8b1e3f; text-align: center; display: block; margin-top: 5px;">Gestisci Album</a>
                <a href="managePrizes.php" class="btn" style="background: transparent; color: #8b1e3f; text-align: center; display: block; margin-top: 5px;">Gestisci Premi</a>
            <?php endif; ?>
        </form>
    </div>


    <!-- Pulsante Home -->
    <a href="choice.php" id="home-btn" title="Back">🏠</a>

    <!-- Pulsante View (se la band esiste) -->
    <?php if ($band): ?>
        <a href="viewBand.php?id=<?= $band['id'] ?>" id="view-btn" title="Vedi Profilo Pubblico">👁️</a>
    <?php endif; ?>

    <!-- Rotellina tema -->
    <div id="theme-picker" style="position: fixed; bottom: 20px; right: 20px; font-size: 30px; cursor: pointer; z-index: 1000;">
        ⚙️
        <div id="theme-options" style="display: none; position: absolute; bottom: 50px; right: 0; background: rgba(0,0,0,0.7); padding: 10px; border-radius: 5px;">
            <button data-theme="theme-default" style="display: block; margin: 5px 0; padding: 5px 10px; background: none; border: 1px solid #fff; color: #fff; cursor: pointer;">Base</button>
            <button data-theme="theme-red-black" style="display: block; margin: 5px 0; padding: 5px 10px; background: none; border: 1px solid #fff; color: #fff; cursor: pointer;">Rosso/Nero</button>
            <button data-theme="theme-purple-red" style="display: block; margin: 5px 0; padding: 5px 10px; background: none; border: 1px solid #fff; color: #fff; cursor: pointer;">Viola/Rosso</button>
            <button data-theme="theme-white-black" style="display: block; margin: 5px 0; padding: 5px 10px; background: none; border: 1px solid #fff; color: #fff; cursor: pointer;">Bianco/Nero</button>
            <button data-theme="theme-wood-white" style="display: block; margin: 5px 0; padding: 5px 10px; background: none; border: 1px solid #fff; color: #fff; cursor: pointer;">Legno/Bianco</button>
        </div>
    </div>

    <script>
        const picker = document.getElementById("theme-picker");
        const options = document.getElementById("theme-options");

        picker.addEventListener("click", () => {
            options.style.display = options.style.display === "block" ? "none" : "block";
        });

        document.querySelectorAll("#theme-options button").forEach(btn => {
            btn.addEventListener("click", () => {
                const theme = btn.dataset.theme;
                document.body.className = theme;
                document.cookie = "theme=" + theme + ";path=/;max-age=" + (30*24*60*60);
            });
        });
    </script>
</body>
</html>