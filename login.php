<?php
session_start();

$logged = $_SESSION['loggedin'] ?? false;
$username = $_SESSION['username'] ?? "";

if ($logged && $username !== "") {
    header("Location: choice.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'theme-default';
$err = $_GET['error'] ?? -1;
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - BandBoard</title>

    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login-theme.css">
</head>

<body class="<?php echo $theme; ?>">

    <!-- linee decorative -->
    <div class="line first"></div>
    <div class="line second"></div>

    <!-- CARD LOGIN -->
    <div class="card">
        <div class="side-text">BAND BOARD</div>

        <h1 class="title">
            Login <span>Area</span>
        </h1>

        <p class="desc">
            Accedi con le tue credenziali per continuare.
        </p>

        <?php if ($err == 1): ?>
            <p class="error">Credenziali non valide. Riprova.</p>
        <?php endif; ?>

        <form action="dolog.php" method="POST" class="login-form">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn">Accedi</button>
        </form>

        <p class="signin-link">
            Non hai un account?
            <a href="signIn.php">Registrati</a>
        </p>
    </div>

    <!-- ROTELLINA TEMA -->
    <div id="theme-picker">
        ⚙️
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
