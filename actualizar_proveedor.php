<?php
require 'config.php';

// Reporte estricto para ver errores claros
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id      = trim($_POST['id'] ?? '');
$nit     = trim($_POST['nit'] ?? '');
$nombre  = trim($_POST['nombre'] ?? '');
$correo  = trim($_POST['correo'] ?? '');
$empresa = trim($_POST['empresa'] ?? '');

if ($id === '' || $nit === '' || $nombre === '' || $correo === '' || $empresa === '') {
    http_response_code(400);
    echo "Faltan datos obligatorios.";
    exit;
}

try {
    // Transacción corta para minimizar locks
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "UPDATE proveedores
         SET nit = ?, nombre = ?, correo = ?, empresa = ?
         WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param("ssssi", $nit, $nombre, $correo, $empresa, $id);
    $stmt->execute();

    $conn->commit();

    header("Location: index.php?ok=1");
    exit;
} catch (Throwable $e) {
    // Si hubo lock/timeout u otro error, deshacer
    if ($conn->errno) {
        $conn->rollback();
    }
    // Mensaje útil durante pruebas (puedes cambiar por un redirect con ?error=1)
    echo "Error al actualizar: " . $e->getMessage();
}
