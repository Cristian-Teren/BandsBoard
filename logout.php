<?php
session_start();
$_SESSION = array();

// Se si usa anche la gestione dei cookie di sessione, distruggi il cookie.
// Nota: Questo cancellerà il cookie di sessione (PHPSESSID) dal browser.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
              $params["path"], $params["domain"],
              $params["secure"], $params["httponly"]
    );
}

session_destroy();


header("Location: login.php");
exit;
?>