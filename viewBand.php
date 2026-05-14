<?php
session_start();
require 'connect.php';

$theme = $_COOKIE['theme'] ?? 'theme-default';
$band_id = $_GET['id'] ?? null;

if (!$band_id || !is_numeric($band_id)) {
    die("ID band non valido.");
}

$pdo = connectDB();
$sql = "SELECT * FROM band WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $band_id, PDO::PARAM_INT);
$stmt->execute();
$band = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$band) {
    die("Band non trovata.");
}

// Fetch members
$sql_members = "SELECT m.* FROM member m JOIN band_assets ba ON m.member_id = ba.member_id WHERE ba.band_id = :band_id";
$stmt_members = $pdo->prepare($sql_members);
$stmt_members->bindParam(':band_id', $band_id, PDO::PARAM_INT);
$stmt_members->execute();
$members = $stmt_members->fetchAll(PDO::FETCH_ASSOC);

// Fetch albums
$sql_albums = "SELECT a.* FROM album a JOIN band_assets ba ON a.album_id = ba.album_id WHERE ba.band_id = :band_id";
$stmt_albums = $pdo->prepare($sql_albums);
$stmt_albums->bindParam(':band_id', $band_id, PDO::PARAM_INT);
$stmt_albums->execute();
$albums = $stmt_albums->fetchAll(PDO::FETCH_ASSOC);

// Fetch prizes
$sql_prizes = "SELECT p.* FROM prize p JOIN band_assets ba ON p.prize_id = ba.prize_id WHERE ba.band_id = :band_id";
$stmt_prizes = $pdo->prepare($sql_prizes);
$stmt_prizes->bindParam(':band_id', $band_id, PDO::PARAM_INT);
$stmt_prizes->execute();
$prizes = $stmt_prizes->fetchAll(PDO::FETCH_ASSOC);

$prize_types = [
    1 => "Disco d'Oro",
    2 => "Disco di Platino",
    3 => "Grammy Award",
    4 => "Best Rock Band",
    5 => "MTV Music Award",
    6 => "Sanremo"
];
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($band['name']) ?> - BandBoard</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>
        .profile-info {
            text-align: left;
            margin-top: 30px;
            font-size: 18px;
            line-height: 2;
        }
        .profile-info span.label {
            font-weight: bold;
            color: #8b1e3f;
        }
        .card {
            max-height: 85vh;
            overflow-y: auto;
        }
        .card::-webkit-scrollbar { width: 8px; }
        .card::-webkit-scrollbar-track { background: rgba(0,0,0,0.05); border-radius: 4px; }
        .card::-webkit-scrollbar-thumb { background: #8b1e3f; border-radius: 4px; }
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
            cursor: pointer;
        }
        #back-btn:hover { background: #8b1e3f; }
    </style>
</head>
<body class="<?= htmlspecialchars($theme) ?>">

    <div class="line first"></div>
    <div class="line second"></div>

    <div class="card">
        <div class="side-text">PUBLIC PROFILE</div>

        <div class="title" style="font-size: 50px;">
            <?= htmlspecialchars($band['name']) ?>
        </div>

        <div class="desc">
            Profilo pubblico
        </div>

        <div class="profile-info">
            <div><span class="label">Genere:</span> <?= htmlspecialchars($band['genre']) ?></div>
            <div><span class="label">Anno Formazione:</span> <?= htmlspecialchars($band['year']) ?></div>
            <div><span class="label">Tipo:</span> <?= $band['isGroup'] ? "Band" : "Cantante Singolo" ?></div>
        </div>

        <hr style="border: 0; border-top: 1px solid #ccc; margin: 30px 0;">

        <div class="side-text" style="top: 250px;">LINEUP</div>
        <div class="title" style="font-size: 30px; margin-bottom: 20px;">
            Componenti
        </div>

        <?php if (empty($members)): ?>
            <p style="color: #666; font-style: italic;">Nessun componente inserito al momento.</p>
        <?php else: ?>
            <div style="text-align: left; background: rgba(0,0,0,0.05); padding: 20px; border-radius: 10px;">
                <?php foreach ($members as $m): ?>
                    <div style="margin-bottom: 15px; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 10px;">
                        <strong style="font-size: 18px; color: #8b1e3f;"><?= htmlspecialchars($m['name'] . ' ' . $m['surname']) ?></strong> 
                        <?php if($m['nickname']): ?>
                            (<em><?= htmlspecialchars($m['nickname']) ?></em>)
                        <?php endif; ?>
                        <br>
                        <span style="font-weight: bold; font-size: 14px;">Ruolo:</span> <?= htmlspecialchars($m['role']) ?>
                        <?php if($m['debut']): ?>
                            | <span style="font-weight: bold; font-size: 14px;">Dal:</span> <?= htmlspecialchars($m['debut']) ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- SEZIONE ALBUM -->
        <hr style="border: 0; border-top: 1px solid #ccc; margin: 30px 0;">
        <div class="title" style="font-size: 30px; margin-bottom: 20px;">
            Discografia
        </div>

        <?php if (empty($albums)): ?>
            <p style="color: #666; font-style: italic;">Nessun album rilasciato.</p>
        <?php else: ?>
            <div style="text-align: left; background: rgba(0,0,0,0.05); padding: 20px; border-radius: 10px;">
                <?php foreach ($albums as $a): ?>
                    <div style="margin-bottom: 15px; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 10px; display: flex; align-items: center; gap: 15px;">
                        <?php if ($a['icon']): ?>
                            <img src="<?= htmlspecialchars($a['icon']) ?>" alt="Cover" style="width: 50px; height: 50px; border-radius: 5px; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 50px; height: 50px; background: #8b1e3f; color: #fff; display: flex; align-items: center; justify-content: center; border-radius: 5px; font-weight: bold;">💿</div>
                        <?php endif; ?>
                        <strong style="font-size: 18px; color: #333;"><?= htmlspecialchars($a['title']) ?></strong> 
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- SEZIONE PREMI -->
        <hr style="border: 0; border-top: 1px solid #ccc; margin: 30px 0;">
        <div class="title" style="font-size: 30px; margin-bottom: 20px;">
            Riconoscimenti
        </div>

        <?php if (empty($prizes)): ?>
            <p style="color: #666; font-style: italic;">Nessun premio registrato.</p>
        <?php else: ?>
            <div style="text-align: left; background: rgba(0,0,0,0.05); padding: 20px; border-radius: 10px;">
                <?php foreach ($prizes as $p): ?>
                    <div style="margin-bottom: 10px; padding: 5px 0;">
                        🏆 <strong style="font-size: 16px; color: #8b1e3f;"><?= htmlspecialchars($prize_types[$p['type']] ?? "Premio Sconosciuto") ?></strong>
                        <?php if($p['award_date']): ?>
                            - <span style="font-size: 14px; color: #555;">Data: <?= htmlspecialchars($p['award_date']) ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pulsante Back -->
    <a onclick="history.back()" id="back-btn" title="Indietro">🔙</a>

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
