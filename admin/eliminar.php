<?php
// Desde aca elimino un producto y tambien su imagen si tiene una guardada.
session_start();

require_once __DIR__ . '/../includes/autenticacion_admin.php';
require_once __DIR__ . '/../includes/seguridad.php';

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../index.html");
    exit();
}

include __DIR__ . "/../config/conexion.php";

if (isset($_REQUEST["id"])) {
    if (!validar_token_csrf($_REQUEST['token_csrf'] ?? null)) {
        http_response_code(403);
        exit('Solicitud no válida.');
    }
    $id = (int) $_REQUEST["id"]; // Producto que quiero eliminar.

    // 1. Obtener el nombre de la imagen para borrarla del servidor
    $sql_img = "SELECT imagen FROM productos WHERE id = ?";
    $stmt_img = $conexion->prepare($sql_img);
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $res_img = $stmt_img->get_result();

    if ($res_img->num_rows == 1) {
        $prod = $res_img->fetch_assoc();
        $imagen = basename($prod["imagen"]);
        $ruta_imagen = __DIR__ . "/../uploads/" . $imagen;
        if ($imagen != "default.jpg" && file_exists($ruta_imagen)) {
            unlink($ruta_imagen);
        }
    }
    $stmt_img->close();

    // 2. Eliminar el producto de MySQL
    $sql = "DELETE FROM productos WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "
        <script>
            alert('Producto eliminado correctamente');
            window.location.href = '../tienda.php';
        </script>
        ";
    } else {
        echo "Error al eliminar: " . $conexion->error;
    }

    $stmt->close();
}

$conexion->close();
?>
