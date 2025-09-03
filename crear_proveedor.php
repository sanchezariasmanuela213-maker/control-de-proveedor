<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

// Si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nit = $_POST['nit'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $empresa = $_POST['empresa'];

    // Validación básica
    if (!empty($nit) && !empty($nombre) && !empty($correo) && !empty($empresa)) {
        $stmt = $conn->prepare("INSERT INTO proveedores (nit, nombre, correo, empresa) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nit, $nombre, $correo, $empresa);
        $stmt->execute();
        $stmt->close();

        // Redirigir a index.php después de crear
        header("Location: index.php");
        exit;
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Proveedor</title>
    <style>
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
            margin-bottom: 20px;
            margin-top: 50px;
        }
        .icon img {
            width: 35px;
            height: 35px;
            vertical-align: middle;
            margin-right: 10px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            margin: 20px 0;
            font-size: 19px;
            display: flex;
            align-items: center;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
        }
        .usuario {
            margin-top: 200px;
            font-size: 19px;
            text-align: center;
        }
        .contenido {
            flex-grow: 1;
            padding: 30px;
        }
        .formulario {
            background-color: white;
            max-width: 400px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .formulario input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
        }
        .formulario button {
            width: 100%;
            padding: 12px;
            background-color: #005fa6;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .formulario button:hover {
            background-color: #004680;
        }
    </style>
</head>
<body>
<div class="container">
    <aside class="sidebar">
        <img src="imagen/Icono-Sitio.png" class="logo">
        <ul>
            <li><i class="icon"><img src="iconos/dos-personas.png"></i><a href="index.php">Proveedor</a></li>
            <li><i class="icon"><img src="iconos/gmail.png"></i> Enviar Correo</li>
            <li><i class="icon"><img src="iconos/enviar.png"></i> Enviados</li>
           <li><i class="icon"><img src="iconos/perfil.png"></i> <a href="usuario.php">Usuario</a></li>
            <li><i class="icon"><img src="iconos/cerrar-con-llave.png"></i> <a href="logout.php">Cerrar Sesión</a></li>
        </ul>
        <div class="usuario">Bienvenid@ <?= $_SESSION['usuario'] ?></div>
    </aside>

    <main class="contenido">
        <h2>Crear Proveedor</h2>

        <form class="formulario" method="POST" action="">
            <input type="text" name="nit" placeholder="Cédula o NIT" required>
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="text" name="empresa" placeholder="Empresa" required>
            <button type="submit">Crear</button>
            <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        </form>
    </main>
</div>
</body>
</html>
