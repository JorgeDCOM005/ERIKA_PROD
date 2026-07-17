<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
$pagina = 'Clientes';

$clientes = $pdo->query("SELECT * FROM Clientes ORDER BY IdCliente DESC")->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Clientes</h1>
    <a class="btn" href="cliente_form.php">+ Nuevo cliente</a>
</div>

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;flex-wrap:wrap">
    <input class="search" type="text" placeholder="Buscar por nombre, correo o teléfono..."
           data-buscar="#lista-clientes" data-contador="#cont-cli">
    <span id="cont-cli" style="color:var(--primary);font-size:.9rem"></span>
</div>

<?php if (!$clientes): ?>
    <div class="empty">No hay clientes registrados.</div>
<?php else: ?>
<div class="grid" id="lista-clientes">
    <?php foreach ($clientes as $c): ?>
        <div class="card" data-texto="<?= e($c['Nombre'].' '.$c['Apellido'].' '.$c['Correo'].' '.$c['Telefono']) ?>">
            <h3><?= e($c['Nombre'].' '.$c['Apellido']) ?></h3>
            <p><strong>Correo:</strong> <?= e($c['Correo'] ?: '—') ?></p>
            <p><strong>Teléfono:</strong> <?= e($c['Telefono'] ?: '—') ?></p>
            <p><strong>Dirección:</strong> <?= e($c['Direccion'] ?: '—') ?></p>
            <div class="acciones">
                <a class="btn warn sm" href="cliente_form.php?id=<?= (int)$c['IdCliente'] ?>">Editar</a>
                <form method="post" action="cliente_eliminar.php"
                      data-confirmar="¿Eliminar a «<?= e($c['Nombre'].' '.$c['Apellido']) ?>»?"
                      style="margin:0">
                    <input type="hidden" name="id" value="<?= (int)$c['IdCliente'] ?>">
                    <button class="btn danger sm" type="submit">Eliminar</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
