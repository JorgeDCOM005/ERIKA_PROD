<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        try {
            $st = $pdo->prepare("DELETE FROM Clientes WHERE IdCliente=?");
            $st->execute([$id]);
            $_SESSION['flash'] = $st->rowCount()
                ? ['msg' => 'Cliente eliminado ✅', 'tipo' => 'ok']
                : ['msg' => 'Cliente no encontrado.', 'tipo' => 'error'];
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['msg' => 'No se puede eliminar: el cliente tiene pedidos relacionados.', 'tipo' => 'error'];
        }
    }
}
header('Location: clientes.php');
exit;
