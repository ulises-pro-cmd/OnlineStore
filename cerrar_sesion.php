<?php
// Cierro la sesion, limpio el carrito y vuelvo al inicio.

session_start();

$_SESSION["carrito"] = [];
session_unset();

session_destroy();

header("Location: index.html");

exit();

?>
