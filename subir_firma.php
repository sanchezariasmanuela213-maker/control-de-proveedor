<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['firma'])) {
    $archivo = $_FILES['firma'];
    $ruta_destino = 'firma/firma.png';

    if ($archivo['type'] === 'image/png') {
        if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
            $mensaje = "Firma actualizada correctamente.";
        } else {
            $mensaje = "Hubo un error al subir la firma.";
        }
    } else {
        $mensaje = " Solo se permite imagen en formato PNG.";
    }
}
?>

<h2>Subir o reemplazar firma (formato PNG)</h2>

<?php if ($mensaje): ?>
    <p><strong><?= $mensaje ?></strong></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="firma" accept="image/png" required><br><br>
    <button type="submit">Subir firma</button>
</form>
