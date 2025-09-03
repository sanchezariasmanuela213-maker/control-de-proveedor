<?php
// firma_config.php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }

$dir = __DIR__ . '/firma';
if (!is_dir($dir)) { mkdir($dir, 0775, true); }

$flash = "";

// Eliminar firma
if (isset($_GET['del'])) {
    if ($_GET['del'] === 'img'  && file_exists("$dir/firma.png"))  {
        unlink("$dir/firma.png");
        $flash = "✅ Firma (imagen) eliminada.";
    }
    if ($_GET['del'] === 'html' && file_exists("$dir/firma.html")) {
        unlink("$dir/firma.html");
        $flash = "✅ Firma eliminada.";
    }
}

// Subir imagen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'subir_img') {
    if (!empty($_FILES['firma_img']['name']) && $_FILES['firma_img']['error'] === UPLOAD_ERR_OK) {
        $tmp  = $_FILES['firma_img']['tmp_name'];
        $type = @mime_content_type($tmp);
        if (!in_array($type, ['image/png','image/jpeg'])) {
            $flash = "❌ Solo se permite PNG o JPG.";
        } else {
            if (move_uploaded_file($tmp, "$dir/firma.png")) {
                $flash = "✅ Firma (imagen) guardada.";
            } else {
                $flash = "❌ No se pudo guardar (ver permisos de carpeta).";
            }
        }
    } else {
        $flash = "❌ No se recibió archivo.";
    }
}

// Guardar firma creada (tipo texto)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar_html') {
    $nombre = trim($_POST['sf_nombre'] ?? "");
    $cargo  = trim($_POST['sf_cargo']  ?? "");
    $tel    = trim($_POST['sf_tel']    ?? "");
    $email  = trim($_POST['sf_email']  ?? "");

    $html = '<div style="font-family:Arial,sans-serif;margin-top:12px;padding-top:8px;border-top:2px solid #005fa6;color:#333">'.
            '<div style="font-weight:700;color:#005fa6">'.htmlspecialchars($nombre ?: 'Nombre Apellido').'</div>'.
            ($cargo ? '<div style="font-size:12px;color:#444">'.htmlspecialchars($cargo).'</div>' : '').
            ($tel   ? '<div style="font-size:12px;color:#444">'.htmlspecialchars($tel).'</div>'   : '').
            ($email ? '<div style="font-size:12px;color:#444">'.htmlspecialchars($email).'</div>' : '').
            '</div>';

    if (file_put_contents("$dir/firma.html", $html) !== false) {
        $flash = "✅ Firma guardada.";
    } else {
        $flash = "❌ No se pudo guardar (ver permisos de carpeta).";
    }
}

$hasImg      = file_exists("$dir/firma.png");
$hasHtml     = file_exists("$dir/firma.html");
$htmlPreview = $hasHtml ? file_get_contents("$dir/firma.html") : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Configurar firma</title>
<style>
  :root{ --azul:#005fa6; --azul-dark:#004a85; --borde:#e6eaf0; --gris:#cfd8e3; --fondo:#f5f8fa; }
body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f8fa;
        }
        .container {
            display: flex;
            height: 100vh;
        }
         h2{ 
            color:#005fa6; 
            margin:0 0 15px; 
        }
        .sidebar {
            background-color: #005fa6;
            width: 200px;
            padding: 20px;
            color: white;
        }
        .sidebar .logo {
            width: 80%;
            margin: 50px auto 20px;
        }
        .icon img {
            width: 35px;
            height: 35px;
            vertical-align: middle;
            margin-right: 10px;
        }
        .sidebar li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .sidebar li a {
            color: white;
            text-decoration: none;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            margin: 20px 0;
            font-size: 19px;
        }
        .sidebar .usuario {
            margin-top: 200px;
            font-size: 19px;
            text-align: center;
        }
        .contenido{ 
          flex:1; 
          padding:30px; 
        }
        .card{ 
          background:#fff; 
          border:1px solid var(--borde); 
          border-radius:12px;
          box-shadow:0 8px 20px rgba(0,0,0,.06); 
          padding:20px;
         }
        .wrap{ 
          width:980px; 
          max-width:95%; 
          margin:10px auto; 
        }
        .alert{ 
          margin:0 auto 12px; 
          border-radius:8px; 
          padding:10px 12px; 
          font-size:14px; 
          max-width:980px; 
        }
        .ok{ 
          background:#e9f8ee; 
          color:#0b7a2e; 
          border:1px solid #c7f0d3; 
        }
        .err{ 
          background:#fdecec; 
          color:#a42828; 
          border:1px solid #f3c1c1; 
        }
        .grid2{ 
          display:grid; 
          grid-template-columns:1fr 1fr; 
          gap:16px; 
        }
        .subcard{ 
          border:1px solid var(--borde); 
          border-radius:10px; 
          padding:14px; 
        }
        .subcard h3{
           margin:0 0 10px; 
           color:#333; 
          }
        label{
           font-size:13px; 
           color:#555; 
           display:block; 
           margin-top:10px; 
          }
        input[type=text],input[type=file]{ 
          width:100%; 
          padding:10px; 
          border:1px solid var(--gris); 
          border-radius:6px; 
          margin-top:6px; }
        .btn{ 
          background:var(--azul); 
          color:#fff; 
          border:none; 
          border-radius:6px; 
          padding:10px 14px; 
          cursor:pointer; 
          margin-top:10px; 
          font-size:14px; 
        }
        .btn:hover{ 
          background:var(--azul-dark); 
        }
        .link-danger{ 
          color:#a42828; 
          text-decoration:none; 
          font-size:14px; 
          font-weight:bold; 
        }
        .preview{ 
          border:1px dashed var(--gris); 
          border-radius:8px; 
          padding:10px; 
          background:#fafcfe; 
        }
        .row{ 
          display:flex; 
          gap:12px; 
          align-items:center; 
          flex-wrap:wrap; 
          margin-top:8px; 
          justify-content:flex-end; 
        }
        .note{ 
          font-size:12px; 
          color:#666; 
          margin-top:6px; 
          }
</style>
</head>
<body>
<div class="container">
  <aside class="sidebar">
    <img src="imagen/Icono-Sitio.png" class="logo" alt="Logo">
    <ul>
      <li><i class="icon"><img src="iconos/dos-personas.png" alt=""></i><a href="index.php">Proveedor</a></li>
      <li><i class="icon"><img src="iconos/gmail.png" alt=""></i><a href="enviar_correo.php">Enviar Correo</a></li>
      <li><i class="icon"><img src="iconos/enviar.png"></i> <a href="enviados.php">Enviados</a></li>
     <li><i class="icon"><img src="iconos/perfil.png"></i> <a href="usuario.php">Usuario</a></li>
      <li><i class="icon"><img src="iconos/cerrar-con-llave.png" alt=""></i><a href="logout.php">Cerrar Sesión</a></li>
    </ul>
    <div class="usuario">Bienvenid@ <?= htmlspecialchars($_SESSION['usuario']) ?></div>
  </aside>

  <main class="contenido">
    <h2>Configurar firma</h2>
    <?php if ($flash): ?>
      <div class="alert <?= str_starts_with($flash,'✅') ? 'ok':'err' ?>"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>
    <div class="wrap card">
      <div class="grid2">
        <div class="subcard">
          <h3>Montar firma</h3>
          <?php if ($hasImg): ?>
            <div class="preview" style="text-align:center">
              <img src="firma/firma.png?<?= time() ?>" style="max-width:320px">
            </div>
            <form method="post" enctype="multipart/form-data" class="row">
              <input type="hidden" name="accion" value="subir_img">
              <div style="flex:1 1 240px">
                <label>Reemplazar firma (PNG/JPG)</label>
                <input type="file" name="firma_img" accept="image/png,image/jpeg">
              </div>
              <button class="btn" type="submit">Guardar imagen</button>
            </form>
            <div class="row">
              <a class="link-danger" href="?del=img" onclick="return confirm('¿Eliminar firma?')">🗑️ Eliminar firma</a>
            </div>
          <?php else: ?>
            <form method="post" enctype="multipart/form-data">
              <input type="hidden" name="accion" value="subir_img">
              <label>Subir imagen (PNG o JPG)</label>
              <input type="file" name="firma_img" accept="image/png,image/jpeg" required>
              <button class="btn" type="submit">Guardar imagen</button>
              <div class="note">Puedes insertar esta imagen como firma o adjunto.</div>
            </form>
          <?php endif; ?>
        </div>
        <div class="subcard">
          <h3>Crear firma</h3>
          <form method="post">
            <input type="hidden" name="accion" value="guardar_html">
            <label>Nombre</label>
            <input type="text" name="sf_nombre" placeholder="Nombre Apellido">
            <label>Cargo</label>
            <input type="text" name="sf_cargo"  placeholder="Cargo">
            <label>Teléfono</label>
            <input type="text" name="sf_tel"    placeholder="Teléfono">
            <label>Correo</label>
            <input type="text" name="sf_email"  placeholder="correo@empresa.com">
            <button class="btn" type="submit">Guardar firma</button>
          </form>
          <?php if ($hasHtml): ?>
            <div class="preview" style="margin-top:10px"><?= $htmlPreview ?></div>
            <div class="row">
              <a class="link-danger" href="?del=html" onclick="return confirm('¿Eliminar firma?')">🗑️ Eliminar firma</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>
</div>
</body>
</html>
