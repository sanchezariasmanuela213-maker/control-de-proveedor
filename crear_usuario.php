<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }
require 'config.php';

/* Guarda */
$flash = "";
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $cedula = trim($_POST['cedula'] ?? "");
    $nombre = trim($_POST['nombre'] ?? "");
    $correo = trim($_POST['correo'] ?? "");
    $clave  = $_POST['clave'] ?? "";

    if ($cedula && $nombre && $correo && $clave) {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO personal (cedula, nombre, correo, clave) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss",$cedula,$nombre,$correo,$hash);
        if ($stmt->execute()) {
            header("Location: usuarios.php");
            exit;
        } else {
            $flash = "No se pudo guardar. Verifica que la cédula/correo no estén repetidos.";
        }
    } else {
        $flash = "Completa todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Usuario</title>
<style>
  :root{ --azul:#005fa6; --azul-dark:#004a85; --fondo:#f5f8fa; --borde:#cfd8e3; }
  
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
         /* Sidebar (igual a tus otras vistas) */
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
  .content{ 
    flex:1; 
    padding:30px;
 }
 

  /* Card formulario */
  .form-card{
    width:520px; max-width:95%;
    margin:10px auto;
    background:#fff;
    border:1px solid #e6eaf0;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.06);
    padding:22px;
  }
  .form-title{ 
    text-align:center; 
    font-weight:700; 
    color:var(--azul); 
    margin-bottom:14px; 
}

  .field{ 
    margin-bottom:12px; 
}
  .field input{
    width:100%; 
    padding:10px 12px; 
    font-size:14px;
    border:1px solid var(--borde); 
    border-radius:8px; 
    outline:none;
    transition:border .2s, box-shadow .2s;
  }
  .field input:focus{
    border-color:var(--azul);
    box-shadow:0 0 0 3px rgba(0,95,166,.12);
  }

  .btn{
    width:100%; 
    padding:12px; 
    border:none; 
    border-radius:8px;
    background:var(--azul); 
    color:#fff; 
    font-weight:700; 
    cursor:pointer;
  }
  .btn:hover{ 
    background:var(--azul-dark); }

  .alert{
    width:520px; 
    max-width:95%; 
    margin:0 auto 12px;
    background:#fdecec; 
    color:#a42828; 
    border:1px solid #f3c1c1;
    border-radius:8px; 
    padding:10px 12px; 
    font-size:14px;
  }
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
  <main class="content">
    <h2>Crear Usuario</h2>

    <?php if ($flash): ?><div class="alert"><?= htmlspecialchars($flash) ?></div><?php endif; ?>

    <div class="form-card">
      <div class="form-title">Nuevo Usuario</div>
      <form method="post" autocomplete="off">
        <div class="field">
          <input type="text" name="cedula" placeholder="Cédula" required>
        </div>
        <div class="field">
          <input type="text" name="nombre" placeholder="Nombre" required>
        </div>
        <div class="field">
          <input type="email" name="correo" placeholder="Correo" required>
        </div>
        <div class="field">
          <input type="password" name="clave" placeholder="Contraseña" required>
        </div>
        <button class="btn" type="submit">Crear Usuario</button>
      </form>
    </div>
  </main>
</div>
</body>
</html>
