<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM proveedores WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php"); // Regresa a la lista
        exit;
    } else {
        echo "Error al eliminar proveedor.";
    }

    $stmt->close();
} else {
    echo "ID de proveedor no especificado.";
}

$conn->close();
?>
