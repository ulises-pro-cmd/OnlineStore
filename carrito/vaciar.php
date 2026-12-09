<?php
// Dejo el carrito vacio para empezar una compra nueva.
session_start();
$_SESSION['carrito'] = [];
header("Location: ../carrito.php");
exit();
?>
