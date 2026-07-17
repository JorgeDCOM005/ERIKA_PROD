<?php
/**
 * config/auth.php
 * Módulo de autenticación del sistema.
 * Define las credenciales de acceso y la función que protege cada página.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Credenciales de acceso al sistema
const AUTH_USER = 'Jorge Diaz';
const AUTH_PASS = 'uth2025';

/**
 * Verifica que exista una sesión iniciada.
 * Si no la hay, redirige a login.php y detiene la ejecución.
 * Debe llamarse ANTES de imprimir cualquier salida HTML.
 */
function require_login(): void {
    if (empty($_SESSION['auth'])) {
        header('Location: login.php');
        exit;
    }
}
