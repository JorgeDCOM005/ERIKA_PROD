<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$clientes  = $pdo->query("SELECT IdCliente, CONCAT(Nombre,' ',Apellido) AS NombreCompleto
                          FROM Clientes ORDER BY Nombre")->fetchAll();
$productos = $pdo->query("SELECT IdProducto, Nombre, Precio FROM Productos ORDER BY Nombre")->fetchAll();

$sel = ['IdCliente'=>'','IdProducto'=>'','Cantidad'=>1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idCli  = (int)($_POST['IdCliente'] ?? 0);
    $idProd = (int)($_POST['IdProducto'] ?? 0);
    $cant   = (int)($_POST['Cantidad'] ?? 0);

    $errores = [];
    if ($idCli  <= 0) $errores[] = 'Debe elegir un cliente.';
    if ($idProd <= 0) $errores[] = 'Debe elegir un producto.';
    if ($cant   <= 0) $errores[] = 'La cantidad debe ser mayor a 0.';

    if (!$errores) {
        $st = $pdo->prepare("INSERT INTO Pedidos (IdCliente, IdProducto, Cantidad)
                             VALUES (?,?,?)");
        $st->execute([$idCli, $idProd, $cant]);
        $_SESSION['flash'] = ['msg'=>'Pedido creado ✅','tipo'=>'ok'];
        header('Location: pedidos.php'); exit;
    }
    $sel = ['IdCliente'=>$idCli,'IdProducto'=>$idProd,'Cantidad'=>$cant];
}

$pagina = 'Pedidos';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Nuevo pedido</h1>
    <a class="btn ghost" href="pedidos.php">← Volver</a>
</div>

<?php if (!empty($errores)): ?>
    <div class="alert error"><?= implode('<br>', array_map('e', $errores)) ?></div>
<?php endif; ?>

<?php if (!$clientes || !$productos): ?>
    <div class="alert error">
        Necesitas al menos un cliente y un producto registrados para crear un pedido.
    </div>
<?php endif; ?>

<form class="form-card" method="post" action="pedido_form.php">
    <div class="field">
        <label>Cliente</label>
        <select name="IdCliente" required>
            <option value="">— Seleccione —</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= (int)$c['IdCliente'] ?>"
                    <?= ((int)$sel['IdCliente'] === (int)$c['IdCliente']) ? 'selected' : '' ?>>
                    <?= e($c['NombreCompleto']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="field">
        <label>Producto</label>
        <select name="IdProducto" required>
            <option value="">— Seleccione —</option>
            <?php foreach ($productos as $p): ?>
                <option value="<?= (int)$p['IdProducto'] ?>"
                    <?= ((int)$sel['IdProducto'] === (int)$p['IdProducto']) ? 'selected' : '' ?>>
                    <?= e($p['Nombre']) ?> (L. <?= number_format((float)$p['Precio'],2) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="field">
        <label>Cantidad</label>
        <input type="number" name="Cantidad" min="1" value="<?= e($sel['Cantidad']) ?>" required>
    </div>

    <div class="form-actions">
        <button class="btn" type="submit">Crear pedido</button>
        <a class="btn ghost" href="pedidos.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
