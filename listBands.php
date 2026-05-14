<?php
session_start();
$theme = $_COOKIE['theme'] ?? 'theme-default';
require 'connect.php';

$name    = $_POST['name'] ?? '';
$genre   = $_POST['genre'] ?? '';
$year    = $_POST['year'] ?? '';
$isGroup = isset($_POST['isGroup']) ? 1 : null;
$isSolo  = isset($_POST['isSolo']) ? 1 : null;

$bands = [];

try {
    $pdo = connectDB();

    $sql = "SELECT id, name, genre, year, isGroup FROM band WHERE 1=1";
    $params = [];

    if($name !== '') {
        $sql .= " AND name LIKE :name";
        $params[':name'] = "%$name%";
    }
    if($genre !== '') {
        $sql .= " AND genre = :genre";
        $params[':genre'] = $genre;
    }
    if($year !== '' && is_numeric($year)) {
        $sql .= " AND year = :year";
        $params[':year'] = $year;
    }
    if($isGroup !== null && $isSolo === null) {
        $sql .= " AND isGroup = 1";
    } elseif($isSolo !== null && $isGroup === null) {
        $sql .= " AND isGroup = 0";
    }

    $sql .= " ORDER BY name";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $bands = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    $error_message = "Errore: " . $e->getMessage();
}
$pdo = null;
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Band List</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
<style>
/* Contenitore griglia */
.band-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* 2 colonne uguali */
    gap: 25px;
    max-height: 65vh;
    overflow-y: auto;     /* solo verticale */
    overflow-x: hidden;   /* niente scroll orizzontale */
    justify-items: center;
    padding: 15px 20px 15px 20px; /* spazio extra a destra e sinistra */
    box-sizing: content-box;
}

/* Scrollbar verticale personalizzata */
.band-container::-webkit-scrollbar { width: 12px; }
.band-container::-webkit-scrollbar-track { background: rgba(0,0,0,0.1); border-radius: 6px; }
.band-container::-webkit-scrollbar-thumb { background: #8b1e3f; border-radius: 6px; }

/* Card */
.band-card {
    border: 1px solid #660000;
    border-radius: 10px;
    padding: 15px;
    width: 90%;           /* leggermente più piccola per lasciare margine */
    text-align: center;
    background: rgba(255,255,255,0.9);
    transition: transform 0.2s, box-shadow 0.2s;
}

.band-card:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

.band-card h3 { margin:0 0 10px; font-size:18px; color:#660000; }
.band-card p { margin:3px 0; }

@media (max-width: 700px) {
    .band-container { grid-template-columns: 1fr; } /* 1 colonna su mobile */
}
</style>
</head>
<body class="<?= htmlspecialchars($theme) ?>">

<div class="line first"></div>
<div class="line second"></div>

<div class="card" style="max-width: 800px; margin: auto;">
    <div class="side-text">BAND RESULTS</div>
    <div class="title">Band<span>Board</span></div>
    <div class="desc">
        <?php
        if(isset($error_message)) echo "<p style='color:red;'>$error_message</p>";
        elseif(empty($bands)) echo "Nessuna band trovata.";
        else echo "Risultati filtrati:";
        ?>
    </div>

    <div class="band-container">
        <?php foreach($bands as $band): ?>
        <a href="viewBand.php?id=<?= $band['id'] ?>" style="text-decoration: none; color: inherit; display: block;">
            <div class="band-card">
                <h3><?= htmlspecialchars($band['name']) ?></h3>
                <p>🎵 <?= htmlspecialchars($band['genre']) ?></p>
                <p>📅 <?= htmlspecialchars($band['year']) ?></p>
                <p><?= $band['isGroup'] ? "Band" : "Cantante singolo" ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <a href="UserPage.php" class="btn" style="margin-top:20px;">Back</a>
</div>

<div id="theme-picker">⚙️
    <div id="theme-options">
        <button data-theme="theme-default">Base</button>
        <button data-theme="theme-red-black">Rosso/Nero</button>
        <button data-theme="theme-purple-red">Viola/Rosso</button>
        <button data-theme="theme-white-black">Bianco/Nero</button>
        <button data-theme="theme-wood-white">Legno/Bianco</button>
    </div>
</div>

<script>
const picker = document.getElementById("theme-picker");
const options = document.getElementById("theme-options");
picker.addEventListener("click", ()=>{ options.style.display = options.style.display==="block"?"none":"block"; });
document.querySelectorAll("#theme-options button").forEach(btn=>{
    btn.addEventListener("click", ()=>{
        const theme = btn.dataset.theme;
        document.body.className = theme;
        document.cookie = "theme="+theme+";path=/;max-age="+(30*24*60*60);
    });
});
</script>

</body>
</html>