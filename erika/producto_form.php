<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$id    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$esEdit = $id > 0;

// Catálogo de categorías para el <select>
$categorias = $pdo->query("SELECT IdCategoria, Nombre FROM Categorias ORDER BY Nombre")->fetchAll();

// Valores por defecto
$prod = ['Nombre' => '', 'Precio' => '', 'Stock' => '', 'IdCategoria' => ''];

// --- Guardar (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['Nombre'] ?? '');
    $precio = (float)($_POST['Precio'] ?? 0);
    $stock  = (int)($_POST['Stock'] ?? 0);
    $idCat  = (int)($_POST['IdCategoria'] ?? 0);
    $pid    = (int)($_POST['IdProducto'] ?? 0);

    $errores = [];
    if ($nombre === '')        $errores[] = 'El nombre es obligatorio.';
    if ($precio < 0)           $errores[] = 'El precio no puede ser negativo.';
    if ($stock < 0)            $errores[] = 'El stock no puede ser negativo.';
    if ($idCat <= 0)           $errores[] = 'Debe elegir una categoría.';

    if (!$errores) {
        if ($pid > 0) {
            $st = $pdo->prepare("UPDATE Productos
                SET Nombre=?, Precio=?, Stock=?, IdCategoria=?
                WHERE IdProducto=?");
            $st->execute([$nombre, $precio, $stock, $idCat, $pid]);
            $_SESSION['flash'] = ['msg' => 'Producto actualizado ✅', 'tipo' => 'ok'];
        } else {
            $st = $pdo->prepare("INSERT INTO Productos (Nombre, Precio, Stock, IdCategoria)
                VALUES (?,?,?,?)");
            $st->execute([$nombre, $precio, $stock, $idCat]);
            $_SESSION['flash'] = ['msg' => 'Producto creado ✅', 'tipo' => 'ok'];
        }
        header('Location: productos.php');
        exit;
    }
    // Si hubo errores, conservar lo escrito
    $prod = ['Nombre'=>$nombre,'Precio'=>$precio,'Stock'=>$stock,'IdCategoria'=>$idCat];
    $id = $pid; $esEdit = $pid > 0;
}

// --- Cargar producto a editar (GET) ---
if ($esEdit && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $st = $pdo->prepare("SELECT * FROM Productos WHERE IdProducto=?");
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('Producto no encontrado.', 'error'); header('Location: productos.php'); exit; }
    $prod = $row;
}

$pagina = 'Productos';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1><?= $esEdit ? 'Editar producto' : 'Nuevo producto' ?></h1>
    <a class="btn ghost" href="productos.php">← Volver</a>
</div>

<?php if (!empty($errores)): ?>
    <div class="alert error"><?= implode('<br>', array_map('e', $errores)) ?></div>
<?php endif; ?>

<form class="form-card" method="post" action="producto_form.php">
    <input type="hidden" name="IdProducto" value="<?= (int)$id ?>">

    <div class="field">
        <label>Nombre</label>
        <input type="text" name="Nombre" maxlength="150"
               value="<?= e($prod['Nombre']) ?>" required>
    </div>

    <div class="field">
        <label>Precio (L.)</label>
        <input type="number" name="Precio" step="0.01" min="0"
               value="<?= e($prod['Precio']) ?>" required>
    </div>

    <div class="field">
        <label>Stock</label>
        <input type="number" name="Stock" min="0"
               value="<?= e($prod['Stock']) ?>" required>
    </div>

    <div class="field">
        <label>Categoría</label>
        <select name="IdCategoria" required>
            <option value="">— Seleccione —</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= (int)$c['IdCategoria'] ?>"
                    <?= ((int)$prod['IdCategoria'] === (int)$c['IdCategoria']) ? 'selected' : '' ?>>
                    <?= e($c['Nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-actions">
        <button class="btn" type="submit"><?= $esEdit ? 'Guardar cambios' : 'Crear producto' ?></button>
        <a class="btn ghost" href="productos.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
