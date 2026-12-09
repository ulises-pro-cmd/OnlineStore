<?php
// En este archivo dejo preparada la conexion con la base de datos.

$config_local = __DIR__ . '/conexion.local.php';
if (is_file($config_local)) {
    require $config_local;
}

$servidor = $servidor ?? getenv('DB_HOST') ?: 'localhost'; // Servidor de MySQL.
$usuario = $usuario ?? getenv('DB_USER') ?: 'root'; // Usuario de MySQL.
$password = $password ?? getenv('DB_PASSWORD') ?: ''; // Contraseña de MySQL.
$base_datos = $base_datos ?? getenv('DB_NAME') ?: 'onlinestore'; // Base de datos que usa la tienda.

$conexion = new mysqli(
    $servidor,
    $usuario,
    $password,
    $base_datos
);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");

?>
