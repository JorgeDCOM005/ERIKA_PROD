<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Crear categoría
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nueva'])) {
    $nombre = trim($_POST['Nombre'] ?? '');
    if ($nombre !== '') {
        $st = $pdo->prepare("INSERT INTO Categorias (Nombre) VALUES (?)");
        $st->execute([$nombre]);
        flash('Categoría creada ✅');
    } else {
        flash('El nombre es obligatorio.', 'error');
    }
    header('Location: categorias.php'); exit;
}

$pagina = 'Categorías';
$categorias = $pdo->query("
    SELECT c.IdCategoria, c.Nombre, COUNT(p.IdProducto) AS Productos
    FROM Categorias c
    LEFT JOIN Productos p ON p.IdCategoria = c.IdCategoria
    GROUP BY c.IdCategoria, c.Nombre
    ORDER BY c.Nombre
")->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Categorías</h1>
</div>

<form class="form-card" method="post" action="categorias.php" style="margin-bottom:1.4rem">
    <input type="hidden" name="nueva" value="1">
    <div class="field" style="margin-bottom:.6rem">
        <label>Nueva categoría</label>
        <input type="text" name="Nombre" maxlength="100" placeholder="Ej. Lácteos" required>
    </div>
    <button class="btn" type="submit">Agregar</button>
</form>

<?php if (!$categorias): ?>
    <div class="empty">No hay categorías.</div>
<?php else: ?>
<div class="table-wrap">
    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Productos</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($categorias as $c): ?>
            <tr>
                <td><?= (int)$c['IdCategoria'] ?></td>
                <td><?= e($c['Nombre']) ?></td>
                <td><?= (int)$c['Productos'] ?></td>
                <td style="text-align:right">
                    <form method="post" action="categoria_eliminar.php"
                          data-confirmar="¿Eliminar la categoría «<?= e($c['Nombre']) ?>»?"
                          style="margin:0">
                        <input type="hidden" name="id" value="<?= (int)$c['IdCategoria'] ?>">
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
