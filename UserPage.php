<?php
session_start();
$theme = $_COOKIE['theme'] ?? 'theme-default';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>User Page - BandBoard</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
</head>
<body class="<?= htmlspecialchars($theme) ?>">

<div class="line first"></div>
<div class="line second"></div>

<div class="card">
    <div class="side-text">MUSIC PLATFORM</div>

    <div class="title">Band<span>Board</span></div>

    <div class="desc">
        Search and discover your favourite bands and solo artists!<br>
        Filter by name, genre, year, and type.
    </div>

    <form action="listBands.php" method="POST" style="margin-top:20px;">

        <!-- Select genere -->
        <select name="genre" style="width:95%; padding:8px; margin-bottom:10px;">
            <option value="">Tutti i generi</option>
            <option value="Heavy Metal">Heavy Metal</option>
            <option value="Alternative Rock">Alternative Rock</option>
            <option value="Pop">Pop</option>
            <option value="Pop Rock">Pop Rock</option>
            <option value="Soul/Pop">Soul/Pop</option>
            <option value="Indie Rock">Indie Rock</option>
            <option value="Funk">Funk</option>
            <option value="Electropop">Electropop</option>
        </select>
		
		<!-- Cerca per nome -->
        <input type="text" name="name" placeholder="Cerca nome..." style="width:90%; padding:8px; margin-bottom:10px;">

        <!-- Input anno -->
        <input type="text" name="year" placeholder="Es: 1998" style="width:90%; padding:8px; margin-bottom:10px;">

        <!-- Checkbox tipo -->
        <div style="margin-bottom:15px;">
            <label><input type="checkbox" name="isGroup" value="1"> Solo band</label>
            <label style="margin-left:15px;"><input type="checkbox" name="isSolo" value="1"> Solo cantanti singoli</label>
        </div>

        <button type="submit" class="btn">Search</button>
    </form>
</div>

<!-- Pulsante Home in alto a sinistra -->
<a href="index.php" id="home-btn" title="Home" style="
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
">🏠</a>

<!-- Logout in basso a sinistra -->
<a href="logout.php" id="logout-btn" title="Logout" style="
    position: fixed;
    bottom: 20px;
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
">⎋</a>

<!-- Rotellina tema -->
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