<?php
/**
 * login.php
 * Formulario de acceso al sistema.
 */
require __DIR__ . '/config/auth.php';

// Si ya hay sesión iniciada, no tiene sentido ver el login otra vez
if (!empty($_SESSION['auth'])) {
    header('Location: index.php');
    exit;
}

function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = $_POST['clave'] ?? '';

    if ($usuario === AUTH_USER && $clave === AUTH_PASS) {
        // Evita fijación de sesión al iniciar sesión correctamente
        session_regenerate_id(true);
        $_SESSION['auth']    = true;
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit;
    }

    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Pedidos Erika Lagos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="login-body">
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-brand">
                <span class="brand-mark">EL</span>
                <span class="brand-text">
                    <strong>Erika Lagos</strong>
                    <small>Sistema de Pedidos</small>
                </span>
            </div>

            <h1>Iniciar sesión</h1>
            <p class="muted">Ingresa tus credenciales para continuar.</p>

            <?php if ($error): ?>
                <div class="alert error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" class="login-form" autocomplete="off">
                <label>
                    Usuario
                    <input type="text" name="usuario" value="<?= e($usuario ?? '') ?>" required autofocus>
                </label>
                <label>
                    Contraseña
                    <input type="password" name="clave" required>
                </label>
                <button type="submit" class="btn btn-primary btn-block">Entrar</button>
            </form>
        </div>
    </div>
</body>
</html>
