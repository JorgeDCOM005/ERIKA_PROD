<?php
/**
 * logout.php
 * Cierra la sesión activa y redirige al login.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
