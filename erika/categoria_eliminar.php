<?php
require __DIR__ . '/config/auth.php';
require_login();
require __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        try {
            $st = $pdo->prepare("DELETE FROM Categorias WHERE IdCategoria=?");
            $st->execute([$id]);
            $_SESSION['flash'] = $st->rowCount()
                ? ['msg' => 'Categoría eliminada ✅', 'tipo' => 'ok']
                : ['msg' => 'Categoría no encontrada.', 'tipo' => 'error'];
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['msg' => 'No se puede eliminar: la categoría tiene productos.', 'tipo' => 'error'];
        }
    }
}
header('Location: categorias.php');
exit;
