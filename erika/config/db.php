<?php
/**
 * config/db.php
 * Conexión a MySQL usando PDO.
 * En XAMPP por defecto: usuario "root" sin contraseña.
 * Si pusiste contraseña a root, cámbiala abajo en $pass.
 */

$host   = '127.0.0.1';
$dbname = 'BDMovilII';
$user   = 'root';
$pass   = '';            // <-- contraseña de MySQL (vacía en XAMPP por defecto)
$port   = 3306;

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Error de conexión a la base de datos: ' . $e->getMessage());
}
