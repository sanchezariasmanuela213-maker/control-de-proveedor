<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

// Lógica del buscador
$busqueda = isset($_GET['buscar']) ? $conn->real_escape_string($_GET['buscar']) : '';
if ($busqueda) {
    $resultado = $conn->query("SELECT * FROM proveedores WHERE nombre LIKE '%$busqueda%' OR nit LIKE '%$busqueda%'");
} else {
    $resultado = $conn->query("SELECT * FROM proveedores");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista Proveedores</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        /* Aquí están todos los estilos CSS que incluiste */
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
        .contenido {
            flex-grow: 1;
            padding: 30px;
        }
        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-crear {
            display: inline-flex;
            align-items: center;
            background-color: #005fa6;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
            transition: 0.3s;
        }
        .btn-crear:hover {
            background-color: #004a85;
        }
        .icono-btn {
            width: 25px;
            height: 25px;
            margin-right: 8px;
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
        .icono-buscar {
            width: 20px;
            height: 20px;
            vertical-align: middle;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        table th {
            background-color: #005fa6;
            color: white;
        }
        .accion-icono {
            width: 25px;
            height: 25px;
            vertical-align: middle;
            margin: 0 5px;
            cursor: pointer;
        }
        td.acciones {
            text-align: center;
        }

      /* Fondo del modal */
.modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

/* Contenido del modal */
.modal-content {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    width: 400px;
    max-width: 90%;
    animation: slideDown 0.3s ease-in-out;
    box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
}

/* Animación de entrada */
@keyframes slideDown {
    from { transform: translateY(-50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* Encabezado del modal */
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 10px;
}

.modal-header h3 {
    margin: 0;
    color: #005fa6;
    font-size: 20px;
}

.cerrar-modal {
    cursor: pointer;
    font-size: 22px;
    font-weight: bold;
    color: #999;
}

.cerrar-modal:hover {
    color: #005fa6;
}

/* Inputs */
.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-weight: bold;
    color: #333;
    font-size: 14px;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    transition: border 0.2s;
}

.form-group input:focus {
    border-color: #005fa6;
    outline: none;
    box-shadow: 0 0 5px rgba(0, 95, 166, 0.3);
}

/* Botón Guardar */
.btn-guardar {
    width: 100%;
    background-color: #005fa6;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-guardar:hover {
    background-color: #004a85;
}
    </style>
</head>
<body>
<div class="container">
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

    <main class="contenido">
        <div class="encabezado">
            <h2>Lista Proveedores</h2>
            <a href="crear_proveedor.php" class="btn-crear">
                <img src="iconos/agregar-usuario.png" alt="Crear" class="icono-btn">
                Crear Proveedor
            </a>
        </div>

        <!-- Buscador -->
        <form class="buscador" method="GET" action="">
            <input type="text" name="buscar" placeholder="Buscar por NIT o nombre" value="<?= htmlspecialchars($busqueda) ?>">
            <button type="submit">
                <img src="iconos/lupa.png" alt="Buscar" class="icono-buscar">
            </button>
        </form>

        <!-- Tabla de proveedores -->
        <table>
            <thead>
            <tr>
                <th>Nit</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Empresa</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila['nit'] ?></td>
                    <td><?= $fila['nombre'] ?></td>
                    <td><?= $fila['correo'] ?></td>
                    <td><?= $fila['empresa'] ?></td>
                    <td class="acciones">
                        <img class="accion-icono" src="iconos/lapiz.png" alt="Editar"
                             onclick="abrirModal(<?= $fila['id'] ?>, '<?= $fila['nit'] ?>', '<?= $fila['nombre'] ?>', '<?= $fila['correo'] ?>', '<?= $fila['empresa'] ?>')">
                        <a href="eliminar_proveedor.php?id=<?= $fila['id'] ?>" onclick="return confirm('¿Eliminar proveedor?')">
                            <img class="accion-icono" src="iconos/basura.png" alt="Eliminar">
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>

<!-- MODAL EDITAR -->
<div class="modal" id="modalEditar">
    <div class="modal-content">
        <div class="modal-header">
            <h3> Editar Proveedor</h3>
            <span class="cerrar-modal" onclick="cerrarModal()">&times;</span>
        </div>
        <form method="POST" action="actualizar_proveedor.php" class="form-editar">
            <input type="hidden" name="id" id="edit-id">

            <div class="form-group">
                <label for="edit-nit">NIT</label>
                <input type="text" name="nit" id="edit-nit" placeholder="NIT" required>
            </div>

            <div class="form-group">
                <label for="edit-nombre">Nombre</label>
                <input type="text" name="nombre" id="edit-nombre" placeholder="Nombre" required>
            </div>

            <div class="form-group">
                <label for="edit-correo">Correo</label>
                <input type="email" name="correo" id="edit-correo" placeholder="Correo" required>
            </div>

            <div class="form-group">
                <label for="edit-empresa">Empresa</label>
                <input type="text" name="empresa" id="edit-empresa" placeholder="Empresa" required>
            </div>

            <button type="submit" class="btn-guardar">
                 Guardar Cambios
            </button>
        </form>
    </div>
</div>

<script>
function abrirModal(id, nit, nombre, correo, empresa) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-nit').value = nit;
    document.getElementById('edit-nombre').value = nombre;
    document.getElementById('edit-correo').value = correo;
    document.getElementById('edit-empresa').value = empresa;
    document.getElementById('modalEditar').style.display = 'flex';
}
function cerrarModal() {
    document.getElementById('modalEditar').style.display = 'none';
}
</script>
</body>
</html>
