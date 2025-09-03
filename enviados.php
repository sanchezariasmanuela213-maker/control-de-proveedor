    <?php
    session_start();
    if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }
    require 'config.php';

    $busqueda = isset($_GET['buscar']) ? $conn->real_escape_string($_GET['buscar']) : '';
if ($busqueda !== '') {
    $resultado = $conn->query("SELECT * FROM correos_enviados WHERE correo_destino LIKE '%$busqueda%' OR asunto LIKE '%$busqueda%' ORDER BY fecha_envio DESC");
} else {
    $resultado = $conn->query("SELECT * FROM correos_enviados ORDER BY fecha_envio DESC");
}

    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="UTF-8">
    <title>Correo Enviados</title>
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
        .contenido { 
            flex: 1; 
            padding: 30px; }
        h2 { 
            color: #005fa6;
         }
            .accion-icono {
            width: 25px;
            height: 25px;
            vertical-align: middle;
            margin: 0 5px;
            cursor: pointer;
        }
         .icono-buscar {
            width: 20px;
            height: 20px;
            vertical-align: middle;
        }

         .buscador {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        .buscador input {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px 0 0 4px;
            flex: 1;
        }
        .buscador button {
            background-color: #e7e7e7ff;
            border: none;
            padding: 8px;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
        }
        .buscador button:hover {
            background-color: #004f8a;
        }

        .tabla { 
            width: 100%;
             border-collapse: collapse; 
             margin-top: 20px; 
            }
        .tabla th, .tabla td { 
            border: 1px solid #ccc;
            padding: 10px; 
            text-align: left; 
        }
        .tabla th { 
            background: #005fa6; 
            color: white; 
        }
        .tabla td:last-child { 
            text-align: center; 
        }
        .icono-borrar {
             cursor: pointer; 
             color: #a42828; 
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
        <h2>Correo Enviados</h2>
              <!-- Buscador -->
        <form class="buscador" method="GET" action="">
            <input type="text" name="buscar" placeholder="Buscar por nombre" value="<?= htmlspecialchars($busqueda) ?>">
            <button type="submit">
                <img src="iconos/lupa.png" alt="Buscar" class="icono-buscar">
            </button>
        </form>

        <table class="tabla">
        <tr>
            <th>Correo</th>
            <th>Asunto</th>
            <th>Mensaje</th>
            <th>Acciones</th>
        </tr>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($fila['correo_destino']) ?></td>
            <td><?= htmlspecialchars($fila['asunto']) ?></td>
            <td><?= htmlspecialchars(strip_tags($fila['mensaje'])) ?></td>
            <td><a href="eliminar_envio.php?id=<?= $fila['id'] ?>" class="icono-borrar">
                <img class="accion-icono" src="iconos/basura.png" alt="Eliminar"></a></td>
        </tr>
        <?php endwhile; ?>
        </table>
    </main>
    </div>
    </body>
    </html>
