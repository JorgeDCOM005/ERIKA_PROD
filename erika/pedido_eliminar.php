<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $st = $pdo->prepare("DELETE FROM Pedidos WHERE IdPedido=?");
        $st->execute([$id]);
        $_SESSION['flash'] = $st->rowCount()
            ? ['msg' => 'Pedido eliminado ✅', 'tipo' => 'ok']
            : ['msg' => 'Pedido no encontrado.', 'tipo' => 'error'];
    }
}
header('Location: pedidos.php');
exit;
