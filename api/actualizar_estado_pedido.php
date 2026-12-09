<?php
// Recibo el pedido y el nuevo estado para actualizarlo desde el panel.
session_start();
include __DIR__ . "/../config/conexion.php";

if (isset($_POST['venta_id']) && isset($_POST['estado'])) {
    $venta_id = intval($_POST['venta_id']); // Pedido que voy a actualizar.
    $estado = $_POST['estado']; // Nuevo estado elegido en el panel.

    $stmt = $conexion->prepare("UPDATE ventas SET estado = ? WHERE id = ?");
    $stmt->bind_param("si", $estado, $venta_id);
    $stmt->execute();

    echo json_encode(['status' => 'success']);
}
