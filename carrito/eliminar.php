<?php
// Quita del carrito el producto identificado por el parámetro id.
session_start();
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    unset($_SESSION['carrito'][$id]);
}
header("Location: ../carrito.php");
exit();
?>
