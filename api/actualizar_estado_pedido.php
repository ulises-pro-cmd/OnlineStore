<?php
// Recibo el pedido y el nuevo estado para actualizarlo desde el panel.
session_start();
require_once __DIR__ . "/../includes/seguridad.php";
include __DIR__ . "/../config/conexion.php";

exigir_administrador();

header('Content-Type: application/json; charset=utf-8');
$estados_validos = ['pendiente', 'atendido', 'cancelado'];

if (isset($_POST['venta_id'], $_POST['estado'])
    && validar_token_csrf($_POST['token_csrf'] ?? null)
    && in_array($_POST['estado'], $estados_validos, true)) {
    $venta_id = intval($_POST['venta_id']); // Pedido que voy a actualizar.
    $estado = $_POST['estado']; // Nuevo estado elegido en el panel.

    $stmt = $conexion->prepare("UPDATE ventas SET estado = ? WHERE id = ?");
    $stmt->bind_param("si", $estado, $venta_id);
    $stmt->execute();

    echo json_encode(['status' => 'success']);
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Solicitud no válida.']);
}
