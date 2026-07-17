<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
$pagina = 'Pedidos';

$sql = "SELECT pe.IdPedido, pe.Cantidad, pe.FechaPedido,
               CONCAT(cl.Nombre,' ',cl.Apellido) AS NombreCompleto,
               pr.Nombre AS ProductoNombre, pr.Precio,
               (pr.Precio * pe.Cantidad) AS Total
        FROM Pedidos pe
        JOIN Clientes  cl ON cl.IdCliente  = pe.IdCliente
        JOIN Productos pr ON pr.IdProducto = pe.IdProducto
        ORDER BY pe.IdPedido DESC";
$pedidos = $pdo->query($sql)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Pedidos</h1>
    <a class="btn" href="pedido_form.php">+ Nuevo pedido</a>
</div>

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;flex-wrap:wrap">
    <input class="search" type="text" placeholder="Buscar por cliente o producto..."
           data-buscar="#tbody-pedidos" data-contador="#cont-ped">
    <span id="cont-ped" style="color:var(--primary);font-size:.9rem"></span>
</div>

<?php if (!$pedidos): ?>
    <div class="empty">No hay pedidos registrados.</div>
<?php else: ?>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>#</th><th>Cliente</th><th>Producto</th>
                <th>Cantidad</th><th>Total</th><th>Fecha</th><th></th>
            </tr>
        </thead>
        <tbody id="tbody-pedidos">
        <?php foreach ($pedidos as $p): ?>
            <tr data-texto="<?= e($p['NombreCompleto'].' '.$p['ProductoNombre']) ?>">
                <td><?= (int)$p['IdPedido'] ?></td>
                <td><?= e($p['NombreCompleto']) ?></td>
                <td><?= e($p['ProductoNombre']) ?></td>
                <td><?= (int)$p['Cantidad'] ?></td>
                <td>L. <?= number_format((float)$p['Total'], 2) ?></td>
                <td><?= e(date('d/m/Y', strtotime($p['FechaPedido']))) ?></td>
                <td style="text-align:right">
                    <form method="post" action="pedido_eliminar.php"
                          data-confirmar="¿Eliminar el pedido #<?= (int)$p['IdPedido'] ?>?"
                          style="margin:0">
                        <input type="hidden" name="id" value="<?= (int)$p['IdPedido'] ?>">
                        <button class="btn danger sm" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
