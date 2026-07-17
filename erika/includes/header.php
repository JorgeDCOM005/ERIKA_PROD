<?php
/**
 * includes/header.php
 * Cabecera común: abre el HTML, carga estilos y muestra el menú.
 * Define helpers y arranca la sesión (para mensajes flash).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escapa texto para mostrarlo de forma segura en HTML. */
function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

/** Guarda un mensaje para mostrarlo en la siguiente página. */
function flash(string $msg, string $tipo = 'ok'): void {
    $_SESSION['flash'] = ['msg' => $msg, 'tipo' => $tipo];
}

$pagina = $pagina ?? 'Inicio';

/** Mapa de iconos (SVG inline) por sección, solo para presentación. */
$iconos = [
    'Inicio'      => '<path d="M3 11.5 12 4l9 7.5"/><path d="M5 10v9.5a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V10"/>',
    'Productos'   => '<path d="M21 8 12 3 3 8v8l9 5 9-5Z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/>',
    'Clientes'    => '<circle cx="9" cy="8" r="3.2"/><path d="M2.7 19.5a6.3 6.3 0 0 1 12.6 0"/><path d="M16 8.2a3 3 0 1 1 3.2 3"/><path d="M15 13.2c2.6.3 4.6 1.9 5.3 4.1"/>',
    'Categorías'  => '<rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/>',
    'Pedidos'     => '<path d="M4 4h2l1.4 12.2A1.5 1.5 0 0 0 8.9 17.5h9.2a1.5 1.5 0 0 0 1.5-1.3L21 8H6.2"/><circle cx="9.5" cy="21" r="1.3"/><circle cx="17.5" cy="21" r="1.3"/>',
];

/** Devuelve el SVG de un icono de sección. */
function icono_menu(string $nombre, array $iconos): string {
    $paths = $iconos[$nombre] ?? '';
    return '<svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $paths . '</svg>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pagina) ?> · Pedidos Erika Lagos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="app-shell">
    <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Abrir menú" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <span class="brand-mark">EL</span>
            <span class="brand-text">
                <strong>Erika Lagos</strong>
                <small>Sistema de Pedidos</small>
            </span>
        </div>
        <nav class="menu">
            <a href="index.php" class="<?= $pagina==='Inicio'?'active':'' ?>">
                <?= icono_menu('Inicio', $iconos) ?><span>Inicio</span>
            </a>
            <a href="productos.php" class="<?= $pagina==='Productos'?'active':'' ?>">
                <?= icono_menu('Productos', $iconos) ?><span>Productos</span>
            </a>
            <a href="clientes.php" class="<?= $pagina==='Clientes'?'active':'' ?>">
                <?= icono_menu('Clientes', $iconos) ?><span>Clientes</span>
            </a>
            <a href="categorias.php" class="<?= $pagina==='Categorías'?'active':'' ?>">
                <?= icono_menu('Categorías', $iconos) ?><span>Categorías</span>
            </a>
            <a href="pedidos.php" class="<?= $pagina==='Pedidos'?'active':'' ?>">
                <?= icono_menu('Pedidos', $iconos) ?><span>Pedidos</span>
            </a>
        </nav>
        <div class="sidebar-foot">
            <div class="user-box">
                <span class="user-name"><?= e($_SESSION['usuario'] ?? '') ?></span>
                <a href="logout.php" class="logout-link">Cerrar sesión</a>
            </div>
            <span>© <?= date('Y') ?> Erika Lagos</span>
        </div>
    </aside>

    <div class="content-area">
        <header class="topbar">
            <div class="topbar-title">
                <h2><?= e($pagina) ?></h2>
            </div>
        </header>
        <main class="container">
<?php
// Mostrar mensaje flash si existe
if (!empty($_SESSION['flash'])) {
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $icoFlash = ($f['tipo'] === 'error')
        ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>'
        : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>';
    echo '<div class="alert ' . e($f['tipo']) . '">' . $icoFlash . '<span>' . e($f['msg']) . '</span></div>';
}
?>
