<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }
require 'config.php';

// === SMTP (cámbialo por tus datos) ==========================
const SMTP_HOST = 'smtp.gmail.com';         // o smtp.office365.com
const SMTP_USER = 'sanchezariasmanuela213@gmail.com';    // <-- TU correo
const SMTP_PASS = 'mydh pcyx gtti wzlx';        // <-- Contraseña de app (Gmail) / pass SMTP
const SMTP_PORT = 587;                      // 587 TLS

// === Proveedores ============================================
$proveedores = $conn->query("SELECT id, nombre, correo FROM proveedores");

// === Firma disponible =======================================
$hasImg  = file_exists(__DIR__ . '/firma/firma.png');
$hasHtml = file_exists(__DIR__ . '/firma/firma.html');

// === PHPMailer ==============================================
require 'mailer/PHPMailer.php';
require 'mailer/SMTP.php';
require 'mailer/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$flash = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo           = $_POST['correo'] ?? '';
    $asunto           = trim($_POST['asunto'] ?? '');
    $html             = $_POST['html_mensaje'] ?? '';
    $firmaImgUsada    = $_POST['firma_img_usada'] ?? '0';  // 1 si el usuario insertó <img src="firma/firma.png">
    $adjuntarFirmaFlg = $_POST['adjuntar_firma'] ?? '0';   // 1 si quiere adjuntar firma.png
    $hayAdjunto       = isset($_FILES['adjunto']) && $_FILES['adjunto']['error'] === UPLOAD_ERR_OK;

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_USER, 'Sistema Proveedores');
        if ($correo) $mail->addAddress($correo);

        // Adjuntos del usuario
        if ($hayAdjunto) {
            $mail->addAttachment($_FILES['adjunto']['tmp_name'], $_FILES['adjunto']['name']);
        }
        // Adjuntar firma como archivo
        if ($adjuntarFirmaFlg === '1' && $hasImg) {
            $mail->addAttachment(__DIR__ . '/firma/firma.png', 'firma.png');
        }

        // Si en el editor insertaron la firma como <img src="firma/firma.png"> => embebemos con CID
        if ($firmaImgUsada === '1' && $hasImg) {
            $mail->AddEmbeddedImage(__DIR__ . '/firma/firma.png', 'firma_cid');
            $html = str_replace('src="firma/firma.png"', 'src="cid:firma_cid"', $html);
        }

        $mail->isHTML(true);
        $mail->Subject = $asunto !== '' ? $asunto : '(Sin asunto)';
        $mail->Body    = $html !== ''   ? $html   : '(Sin contenido)';

        $mail->send();
        $flash = '<div class="alert ok">✅ Correo enviado correctamente.</div>';
        $stmt = $conn->prepare("INSERT INTO correos_enviados (correo_destino, asunto, mensaje) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $correo, $asunto, $html);
        $stmt->execute();

    } catch (Exception $e) {
        $flash = '<div class="alert err">❌ Error al enviar: '.htmlspecialchars($mail->ErrorInfo).'</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Enviar Correo</title>
<style>
   :root{ --azul:#005fa6; --borde:#e6eaf0; --gris:#cfd8e3; --fondo:#f5f8fa; }
     body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f8fa;
        }
        .container {
            display: flex;
            height: 100vh;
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
  /* Contenido */
  .contenido{ 
    flex:1; padding:30px; }
  h2{ color:#005fa6; 
    margin:0 0 15px; 
  }

  .card{ 
    width:620px; 
    max-width:95%; 
    margin:10px auto; 
    background:#fff; 
    border:1px solid #e6eaf0;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.06); 
    padding:20px; 
  }
  .card-header{ 
    display:flex; 
    align-items:center; 
    justify-content:space-between;
    border-bottom:1px solid #e6eaf0; 
    padding-bottom:8px; 
    margin-bottom:15px; 
  }
  .card-title{ 
    font-size:18px; 
    color:#005fa6; 
    font-weight:700; 
  }

  .campo{ 
    margin-bottom:12px; 
  }
  .campo label{ 
    display:block; 
    font-size:13px; 
    margin-bottom:6px; 
    color:#555; }
  select, input[type=text]{ 
    width:100%; 
    padding:10px; 
    border:1px solid #e6eaf0; 
    border-radius:6px; 
    font-size:14px; 
  }
  input[type=file]{ 
    display:none; 
  }
  .adjunto-info{ 
    font-size:12px; 
    color:#555; 
    margin-top:6px; 
  }

  /* Editor + toolbar */
  .editor-wrap{ 
    position:relative; 
  }
  .editor{ 
    border:1px solid #cfd8e3; 
    border-radius:10px; 
    min-height:200px; 
    padding:12px; 
    background:#fff; 
    outline:none; }
  .editor:focus{ 
    box-shadow:0 0 0 3px rgba(0,95,166,.12); 
    border-color:#005fa6; 
  }

  .toolbar.floating{ 
    position:absolute; 
    bottom:8px; 
    right:8px; 
    display:flex; 
    gap:6px; 
    z-index:2; 
  }
  .toolbar.floating .toolbtn.icon{ 
    background:#fff; 
    border:1px solid #cfd8e3; 
    border-radius:8px; 
    width:32px; 
    height:32px;
    display:flex; 
    align-items:center; 
    justify-content:center; 
    cursor:pointer; 
  }
  .toolbar.floating .toolbtn.icon:hover{ 
    background:#f0f4f8; 
  }
  .toolbar.floating .toolbtn.icon img{ 
    width:18px; 
    height:18px; 
  }

  .tool-group{ 
    position:relative; 
  }
  .format-menu{ 
    position:absolute; 
    top:38px; 
    right:0; 
    background:#fff; 
    border:1px solid #cfd8e3;
    border-radius:8px; 
    box-shadow:0 10px 20px rgba(0,0,0,.08); 
    padding:8px; 
    display:none; 
    z-index:10; 
  }
  .format-menu .toolbtn{ 
    display:block; 
    width:220px; 
    margin:4px 0; 
    padding:8px 10px; 
    font-size:13px;
    background:#fff; 
    border:1px solid #cfd8e3; 
    border-radius:6px; 
    cursor:pointer; 
    text-align:left; 
  }
  .format-menu .toolbtn:hover{ 
    background:#f7fafc;
  }
  .toolbtn:disabled{ 
    opacity:.5; 
    cursor:not-allowed; 
  }

  .boton{ 
    width:100%; 
    padding:12px; 
    background:#005fa6; 
    color:#fff; 
    border:none;
    border-radius:6px; 
    font-weight:700;
    cursor:pointer; 
    margin-top:10px; 
  }

  .boton:hover{ 
    background:#004a85; 
  }

  .alert{ 
    max-width:620px; 
    margin:0 auto 10px; 
    border-radius:8px; 
    padding:10px 12px; 
    font-size:14px; 
  }
  .ok{ 
    background:#e9f8ee; 
    color:#0b7a2e; 
    border:1px solid #c7f0d3;
   }
  .err{ 
    background:#fdecec; 
    color:#a42828; 
    border:1px solid #f3c1c1; }
</style>
</head>
<body>
<div class="container">
  <!-- Sidebar -->
  <aside class="sidebar">
        <img src="imagen/Icono-Sitio.png" class="logo">
        <ul>
            <li><i class="icon"><img src="iconos/dos-personas.png"></i><a href="index.php">Proveedor</a></li>
            <li><i class="icon"><img src="iconos/gmail.png"></i> <a href="enviar_correo.php">Enviar Correo</a></li>
            <li><i class="icon"><img src="iconos/enviar.png"></i> <a href="enviados.php">Enviados</a></li>
            <li><i class="icon"><img src="iconos/perfil.png"></i> <a href="usuario.php">Usuario</a></li>
            <li><i class="icon"><img src="iconos/cerrar-con-llave.png"></i> <a href="logout.php">Cerrar Sesión</a></li>
        </ul>
        <div class="usuario">Bienvenid@ <?= $_SESSION['usuario'] ?></div>
    </aside>

  <!-- Contenido -->
  <main class="contenido">
    <h2>Enviar Correo</h2>
    <?= $flash ?>

    <form class="card" method="POST" enctype="multipart/form-data" onsubmit="return prepararEnvio()">
      <div class="card-header">
        <div class="card-title">Mensaje Nuevo</div>
       
      </div>

      <div class="campo">
        <label>Proveedor</label>
        <select name="correo" required>
          <option value="">Seleccionar</option>
          <?php while ($p = $proveedores->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($p['correo']) ?>">
              <?= htmlspecialchars($p['nombre']) ?> — <?= htmlspecialchars($p['correo']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="campo">
        <label>Asunto</label>
        <input type="text" name="asunto" placeholder="Asunto" required>
      </div>

      <!-- Barra + editor -->
      <div class="editor-wrap">
        <div class="toolbar floating">
          <!-- Formato -->
          <div class="tool-group">
            <button type="button" class="toolbtn icon" id="btnFormato" title="Formato">
              <img src="iconos/formato-de-texto.png" alt="">
            </button>
            <div class="format-menu" id="menuFormato">
              <button type="button" class="toolbtn" onclick="execFmt('bold')">Negrita</button>
              <button type="button" class="toolbtn" onclick="execFmt('italic')">Cursiva</button>
              <button type="button" class="toolbtn" onclick="execFmt('underline')">Subrayado</button>
              <button type="button" class="toolbtn" onclick="execFmt('insertUnorderedList')">Lista</button>
              <button type="button" class="toolbtn" onclick="execFmt('removeFormat')">Quitar formato</button>
            </div>
          </div>

          <!-- Adjunto -->
          <button type="button" class="toolbtn icon" title="Adjuntar archivo"
                  onclick="document.getElementById('fileAdjunto').click()">
            <img src="iconos/adjunto-archivo.png" alt="">
          </button>
          <input type="file" id="fileAdjunto" name="adjunto" onchange="mostrarAdjunto()">

          <!-- Firma -->
          <div class="tool-group">
            <button type="button" class="toolbtn icon" id="btnFirma" title="Opciones de firma">
              <img src="iconos/firma.png" alt="">
              
            </button>
            <div class="format-menu" id="menuFirma">
              <button type="button" class="toolbtn" onclick="insertarFirmaImagen()" <?= $hasImg? '' : 'disabled' ?>>Insertar firma (imagen)</button>
              <button type="button" class="toolbtn" onclick="insertarFirmaHTML()"  <?= $hasHtml? '' : 'disabled' ?>>Insertar firma (HTML)</button>
              <button type="button" class="toolbtn" onclick="adjuntarFirma()" <?= $hasImg? '' : 'disabled' ?>>Adjuntar firma como archivo</button>
              <a class="toolbtn" href="firma_config.php" style="text-decoration:none">Configurar firma…</a>
            </div>
          </div>
        </div>

        <div id="editor" class="editor" contenteditable="true" spellcheck="true"
             placeholder="Escribe tu mensaje aquí..."></div>
      </div>

      <div class="adjunto-info" id="adjuntoInfo"></div>
      <div style="font-size:14px;color:#888">
          <?php if($hasImg): ?>Firma IMG disponible · <?php endif; ?>
          <?php if($hasHtml): ?>Firma HTML disponible · <?php endif; ?>
          <a href="firma_config.php" style="color:#005fa6;text-decoration:none">Configurar firma</a>
        </div>

      <!-- hidden para post -->

      <textarea name="html_mensaje" id="html_mensaje" hidden></textarea>
      <input type="hidden" name="firma_img_usada" id="firma_img_usada" value="0">
      <input type="hidden" name="adjuntar_firma" id="adjuntar_firma" value="0">

      <button class="boton" type="submit">Enviar</button>
    </form>
  </main>
</div>

<script>
// Menús (formato / firma)
const btnFormato  = document.getElementById('btnFormato');
const menuFormato = document.getElementById('menuFormato');
const btnFirma    = document.getElementById('btnFirma');
const menuFirma   = document.getElementById('menuFirma');

btnFormato.addEventListener('click', e => {
  e.stopPropagation();
  menuFormato.style.display = (menuFormato.style.display==='block') ? 'none':'block';
  menuFirma.style.display   = 'none';
});
btnFirma.addEventListener('click', e => {
  e.stopPropagation();
  menuFirma.style.display   = (menuFirma.style.display==='block') ? 'none':'block';
  menuFormato.style.display = 'none';
});
document.addEventListener('click', () => { menuFormato.style.display='none'; menuFirma.style.display='none'; });

function execFmt(cmd){ document.execCommand(cmd,false,null); document.getElementById('editor').focus(); }

// Adjuntos
function mostrarAdjunto(){
  const f = document.getElementById('fileAdjunto');
  const info = document.getElementById('adjuntoInfo');
  info.textContent = f.files.length ? ('Adjunto: ' + f.files[0].name) : '';
}

// Inserta nodo en la posición del cursor
function insertarNodoEnCursor(node){
  const sel = window.getSelection();
  if(!sel || sel.rangeCount===0){ document.getElementById('editor').appendChild(node); return; }
  const range = sel.getRangeAt(0);
  range.deleteContents(); range.insertNode(node);
  range.setStartAfter(node); range.setEndAfter(node);
  sel.removeAllRanges(); sel.addRange(range);
}

// Firma: insertar imagen
function insertarFirmaImagen(){
  fetch('firma/firma.png', {method:'HEAD'})
   .then(r=>{
     if(!r.ok){ alert('No hay firma de imagen guardada. Ve a "Configurar firma".'); return; }
     const img = document.createElement('img');
     img.src = 'firma/firma.png';
     img.alt = 'Firma';
     img.style.maxWidth='240px'; img.style.display='block'; img.style.marginTop='10px';
     insertarNodoEnCursor(img);
     document.getElementById('firma_img_usada').value='1';
     document.getElementById('editor').focus();
   });
}

// Firma: insertar HTML guardado
function insertarFirmaHTML(){
  fetch('firma/firma.html')
   .then(r=>{
     if(!r.ok){ alert('No hay firma HTML guardada. Ve a "Configurar firma".'); return ''; }
     return r.text();
   })
   .then(html=>{
     if(!html) return;
     const cont = document.createElement('div');
     cont.innerHTML = html;
     insertarNodoEnCursor(cont);
     document.getElementById('editor').focus();
   });
}

// Firma: adjuntar archivo
function adjuntarFirma(){
  fetch('firma/firma.png', {method:'HEAD'})
   .then(r=>{
     if(!r.ok){ alert('No hay firma de imagen guardada. Ve a "Configurar firma".'); return; }
     document.getElementById('adjuntar_firma').value='1';
     alert('Se adjuntará la firma como archivo (firma.png).');
   });
}

// Antes de enviar: mover HTML del editor al hidden
function prepararEnvio(){
  document.getElementById('html_mensaje').value = document.getElementById('editor').innerHTML;
  return true;
}
</script>
</body>
</html>
