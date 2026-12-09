<?php
// Cierra la sesión, limpia el carrito y devuelve al usuario al inicio.

session_start();

$_SESSION["carrito"] = [];
session_unset();

session_destroy();

header("Location: index.html");

exit();

?>
