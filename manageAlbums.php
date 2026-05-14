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

// Controlliamo se l'utente ha già una band
$sql_check = "SELECT b.* FROM band b JOIN user_band_permissions ubp ON b.id = ubp.band_id WHERE ubp.user_id = :user_id";
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->bindParam(':user_id', $user_id);
$stmt_check->execute();
$band = $stmt_check->fetch(PDO::FETCH_ASSOC);

if (!$band) {
    header("Location: BandPage.php");
    exit;
}

// Fetch albums
$sql_albums = "SELECT a.* FROM album a JOIN band_assets ba ON a.album_id = ba.album_id WHERE ba.band_id = :band_id";
$stmt_albums = $pdo->prepare($sql_albums);
$stmt_albums->bindParam(':band_id', $band['id']);
$stmt_albums->execute();
$albums = $stmt_albums->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestisci Album - BandBoard</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>
        .card {
            width: 500px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .card::-webkit-scrollbar { width: 8px; }
        .card::-webkit-scrollbar-track { background: rgba(0,0,0,0.05); border-radius: 4px; }
        .card::-webkit-scrollbar-thumb { background: #8b1e3f; border-radius: 4px; }

        .form-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }
        .form-container input[type="text"] {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: 'Poppins', sans-serif;
            width: 95%;
        }
        .form-container label {
            text-align: left;
            font-weight: bold;
            margin-bottom: -5px;
            font-size: 14px;
        }
        
        /* Pulsante Back in alto a sinistra */
        #back-btn {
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
        #back-btn:hover { background: #8b1e3f; }
    </style>
</head>
<body class="<?= htmlspecialchars($theme) ?>">

    <div class="line first"></div>
    <div class="line second"></div>

    <div class="card" style="text-align: center;">
        <div class="side-text">DISCOGRAPHY</div>
        
        <div class="title" style="font-size: 40px;">I tuoi <span>Album</span></div>
        
        <!-- Lista album -->
        <div style="margin-top: 20px; text-align: left;">
            <?php if (empty($albums)): ?>
                <p>Nessun album inserito.</p>
            <?php else: ?>
                <ul style="list-style: none; padding: 0;">
                <?php foreach ($albums as $a): ?>
                    <li style="background: rgba(0,0,0,0.05); margin-bottom: 10px; padding: 10px; border-radius: 5px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="font-size: 16px;">
                            💿 <strong><?= htmlspecialchars($a['title']) ?></strong>
                            <?php if($a['icon']) echo "<br><small>URL Icona: " . htmlspecialchars($a['icon']) . "</small>"; ?>
                        </div>
                        <a href="deleteAlbum.php?id=<?= $a['album_id'] ?>" style="color: red; text-decoration: none; font-weight: bold; margin-left: 10px;" onclick="return confirm('Sicuro di voler rimuovere questo album?');">X</a>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <hr style="border: 0; border-top: 1px solid #ccc; margin: 30px 0;">

        <!-- Form aggiunta album -->
        <div class="title" style="font-size: 30px;">Aggiungi <span>Album</span></div>
        <form action="addAlbum.php" method="POST" class="form-container">
            <input type="hidden" name="band_id" value="<?= $band['id'] ?>">
            
            <label>Titolo dell'Album:</label>
            <input type="text" name="title" required>
            
            <label>URL Icona / Copertina (opzionale):</label>
            <input type="text" name="icon" placeholder="https://...">
            
            <button type="submit" class="btn" style="margin-top: 20px;">Aggiungi Album</button>
        </form>
    </div>

    <!-- Pulsante Back -->
    <a href="BandPage.php" id="back-btn" title="Torna alla Band">🔙</a>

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
