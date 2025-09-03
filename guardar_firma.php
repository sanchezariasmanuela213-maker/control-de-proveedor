<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: login.php'); exit; }

$dir = __DIR__ . '/firma';
if (!is_dir($dir)) { mkdir($dir, 0775, true); }

if (!empty($_FILES['firma']['name']) && $_FILES['firma']['error'] === UPLOAD_ERR_OK) {
    $tmp  = $_FILES['firma']['tmp_name'];
    $type = mime_content_type($tmp);
    if (!in_array($type, ['image/png','image/jpeg'])) {
        echo '<script>alert("Solo se permite PNG o JPG."); history.back();</script>'; exit;
    }
    // Guardamos como firma.png (simple)
    $dest = $dir . '/firma.png';
    move_uploaded_file($tmp, $dest);
    echo '<script>alert("Firma guardada."); window.location="enviar_correo.php";</script>';
} else {
    echo '<script>alert("No se recibió archivo."); history.back();</script>';
}
