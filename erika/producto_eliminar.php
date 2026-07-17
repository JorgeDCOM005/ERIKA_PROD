<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        try {
            $st = $pdo->prepare("DELETE FROM Productos WHERE IdProducto=?");
            $st->execute([$id]);
            $_SESSION['flash'] = $st->rowCount()
                ? ['msg' => 'Producto eliminado ✅', 'tipo' => 'ok']
                : ['msg' => 'Producto no encontrado.', 'tipo' => 'error'];
        } catch (PDOException $e) {
            // Error 1451 = tiene pedidos relacionados (clave foránea)
            $_SESSION['flash'] = ['msg' => 'No se puede eliminar: el producto tiene pedidos relacionados.', 'tipo' => 'error'];
        }
    }
}
header('Location: productos.php');
exit;
