<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
$pagina = 'Inicio';

$totProd  = $pdo->query("SELECT COUNT(*) FROM Productos")->fetchColumn();
$totCli   = $pdo->query("SELECT COUNT(*) FROM Clientes")->fetchColumn();
$totCat   = $pdo->query("SELECT COUNT(*) FROM Categorias")->fetchColumn();
$totPed   = $pdo->query("SELECT COUNT(*) FROM Pedidos")->fetchColumn();

require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Panel principal</h1>
</div>

<div class="tiles">
    <a class="tile" href="productos.php">
        <div class="num"><?= (int)$totProd ?></div>
        <div class="lbl">Productos</div>
    </a>
    <a class="tile" href="clientes.php">
        <div class="num"><?= (int)$totCli ?></div>
        <div class="lbl">Clientes</div>
    </a>
    <a class="tile" href="categorias.php">
        <div class="num"><?= (int)$totCat ?></div>
        <div class="lbl">Categorías</div>
    </a>
    <a class="tile" href="pedidos.php">
        <div class="num"><?= (int)$totPed ?></div>
        <div class="lbl">Pedidos</div>
    </a>
</div>

<p class="muted" style="margin-top:1.5rem;color:var(--muted)">
    Sistema simplificado en PHP + MySQL. Usa el menú superior para administrar
    productos, clientes, categorías y pedidos.
</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
