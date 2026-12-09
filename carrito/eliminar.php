<?php
// Quito del carrito el producto que llega en el parametro id.
session_start();
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    unset($_SESSION['carrito'][$id]);
}
header("Location: ../carrito.php");
exit();
?>
