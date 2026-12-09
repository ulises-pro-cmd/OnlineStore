<?php
// Vacía por completo el carrito almacenado en la sesión del cliente.
session_start();
$_SESSION['carrito'] = [];
header("Location: ../carrito.php");
exit();
?>
