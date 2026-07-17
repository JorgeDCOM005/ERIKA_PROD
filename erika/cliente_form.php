<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$esEdit = $id > 0;
$cli = ['Nombre'=>'','Apellido'=>'','Correo'=>'','Telefono'=>'','Direccion'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['Nombre'] ?? '');
    $apellido = trim($_POST['Apellido'] ?? '');
    $correo   = trim($_POST['Correo'] ?? '');
    $telefono = trim($_POST['Telefono'] ?? '');
    $direccion= trim($_POST['Direccion'] ?? '');
    $cid      = (int)($_POST['IdCliente'] ?? 0);

    $errores = [];
    if ($nombre === '')   $errores[] = 'El nombre es obligatorio.';
    if ($apellido === '') $errores[] = 'El apellido es obligatorio.';

    if (!$errores) {
        if ($cid > 0) {
            $st = $pdo->prepare("UPDATE Clientes
                SET Nombre=?, Apellido=?, Correo=?, Telefono=?, Direccion=?
                WHERE IdCliente=?");
            $st->execute([$nombre,$apellido,$correo,$telefono,$direccion,$cid]);
            $_SESSION['flash'] = ['msg'=>'Cliente actualizado ✅','tipo'=>'ok'];
        } else {
            $st = $pdo->prepare("INSERT INTO Clientes (Nombre,Apellido,Correo,Telefono,Direccion)
                VALUES (?,?,?,?,?)");
            $st->execute([$nombre,$apellido,$correo,$telefono,$direccion]);
            $_SESSION['flash'] = ['msg'=>'Cliente creado ✅','tipo'=>'ok'];
        }
        header('Location: clientes.php'); exit;
    }
    $cli = ['Nombre'=>$nombre,'Apellido'=>$apellido,'Correo'=>$correo,
            'Telefono'=>$telefono,'Direccion'=>$direccion];
    $id = $cid; $esEdit = $cid > 0;
}

if ($esEdit && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $st = $pdo->prepare("SELECT * FROM Clientes WHERE IdCliente=?");
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('Cliente no encontrado.','error'); header('Location: clientes.php'); exit; }
    $cli = $row;
}

$pagina = 'Clientes';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1><?= $esEdit ? 'Editar cliente' : 'Nuevo cliente' ?></h1>
    <a class="btn ghost" href="clientes.php">← Volver</a>
</div>

<?php if (!empty($errores)): ?>
    <div class="alert error"><?= implode('<br>', array_map('e', $errores)) ?></div>
<?php endif; ?>

<form class="form-card" method="post" action="cliente_form.php">
    <input type="hidden" name="IdCliente" value="<?= (int)$id ?>">

    <div class="field">
        <label>Nombre</label>
        <input type="text" name="Nombre" maxlength="50" value="<?= e($cli['Nombre']) ?>" required>
    </div>
    <div class="field">
        <label>Apellido</label>
        <input type="text" name="Apellido" maxlength="50" value="<?= e($cli['Apellido']) ?>" required>
    </div>
    <div class="field">
        <label>Correo</label>
        <input type="email" name="Correo" maxlength="50" value="<?= e($cli['Correo']) ?>">
    </div>
    <div class="field">
        <label>Teléfono</label>
        <input type="text" name="Telefono" maxlength="15" value="<?= e($cli['Telefono']) ?>">
    </div>
    <div class="field">
        <label>Dirección</label>
        <textarea name="Direccion" rows="2" maxlength="300"><?= e($cli['Direccion']) ?></textarea>
    </div>

    <div class="form-actions">
        <button class="btn" type="submit"><?= $esEdit ? 'Guardar cambios' : 'Crear cliente' ?></button>
        <a class="btn ghost" href="clientes.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
