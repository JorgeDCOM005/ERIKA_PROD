<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
$pagina = 'Productos';

$sql = "SELECT p.IdProducto, p.Nombre, p.Precio, p.Stock, p.IdCategoria,
               p.FechaRegistro, c.Nombre AS Categoria
        FROM Productos p
        JOIN Categorias c ON c.IdCategoria = p.IdCategoria
        ORDER BY p.IdProducto DESC";
$productos = $pdo->query($sql)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Productos</h1>
    <a class="btn" href="producto_form.php">+ Nuevo producto</a>
</div>

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;flex-wrap:wrap">
    <input class="search" type="text" placeholder="Buscar productos..."
           data-buscar="#lista-productos" data-contador="#cont-prod">
    <span id="cont-prod" style="color:var(--primary);font-size:.9rem"></span>
</div>

<?php if (!$productos): ?>
    <div class="empty">No hay productos registrados.</div>
<?php else: ?>
<div class="grid" id="lista-productos">
    <?php foreach ($productos as $p): ?>
        <div class="card" data-texto="<?= e($p['Nombre'].' '.$p['Categoria']) ?>">
            <span class="tag"><?= e($p['Categoria']) ?></span>
            <h3><?= e($p['Nombre']) ?></h3>
            <p><strong>Precio:</strong> L. <?= number_format((float)$p['Precio'], 2) ?></p>
            <p><strong>Stock:</strong> <?= (int)$p['Stock'] ?></p>
            <p class="muted">Registrado: <?= e(date('d/m/Y', strtotime($p['FechaRegistro']))) ?></p>
            <div class="acciones">
                <a class="btn warn sm" href="producto_form.php?id=<?= (int)$p['IdProducto'] ?>">Editar</a>
                <form method="post" action="producto_eliminar.php"
                      data-confirmar="¿Eliminar el producto «<?= e($p['Nombre']) ?>»?"
                      style="margin:0">
                    <input type="hidden" name="id" value="<?= (int)$p['IdProducto'] ?>">
                    <button class="btn danger sm" type="submit">Eliminar</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
