<?php
session_start();
// Credenciales de admin
$admin_usuario = "admin";
$admin_contrasena = "1234";
// Verificar login solo si no hay una sesión activa
if (!isset($_SESSION['admin_logueado'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre']) && isset($_POST['contrasena'])) {
        $usuario = strtolower($_POST['nombre'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';
        if ($usuario === $admin_usuario && $contrasena === $admin_contrasena) {
            $_SESSION['admin_logueado'] = true;
        } else {
            die("<h1>Usuario o contraseña incorrectos.</h1><a href='index.html'>Volver</a>");
        }
    } else {
        header("Location: index.html");
        exit;
    }
}
// Procesar acciones del admin
if (isset($_POST['accion'])) {
    switch ($_POST['accion']) {
        case 'activar':
            file_put_contents('examen_activo.txt', '1');
            $mensaje = "Examen activado.";
            break;
        case 'desactivar':
            file_put_contents('examen_activo.txt', '0');
            $mensaje = "Examen desactivado.";
            break;
       case 'eliminar_usuarios':
    file_put_contents('usuarios_registrados.txt', '');
    file_put_contents('resultados.txt', ''); // Limpiar también el archivo de resultados
    $mensaje = "Usuarios y resultados eliminados. Ahora pueden volver a ingresar.";
    break;
      case 'eliminar_usuario':
    if (isset($_POST['matricula_exacta']) && isset($_POST['nombre_exacto'])) {
        $matricula_a_eliminar = trim($_POST['matricula_exacta']);
        $nombre_a_eliminar = trim($_POST['nombre_exacto']);

        // Leer usuarios registrados
        $usuarios_registrados = file_exists('usuarios_registrados.txt') ? file('usuarios_registrados.txt', FILE_IGNORE_NEW_LINES) : [];
        $usuarios_actualizados = array_filter($usuarios_registrados, function($linea) use ($matricula_a_eliminar, $nombre_a_eliminar) {
            $datos = explode(',', $linea);
            // Verificar que la línea tenga al menos 4 partes (matrícula, nombre, grupo, sexo)
            if (count($datos) >= 4) {
                $matricula_archivo = trim($datos[0]);
                $nombre_archivo = trim($datos[1]);
                return !($matricula_archivo === $matricula_a_eliminar && $nombre_archivo === $nombre_a_eliminar);
            }
            return true; // Si la línea no tiene el formato esperado, se conserva
        });
        file_put_contents('usuarios_registrados.txt', implode("\n", $usuarios_actualizados) . "\n");

        // Leer y filtrar resultados
        $resultados = file_exists('resultados.txt') ? file('resultados.txt', FILE_IGNORE_NEW_LINES) : [];
        $resultados_actualizados = array_filter($resultados, function($linea) use ($matricula_a_eliminar, $nombre_a_eliminar) {
            $datos = explode(',', $linea, 6);
            // Verificar que la línea tenga al menos 6 partes (matrícula, nombre, grupo, sexo, fecha, resultados)
            if (count($datos) >= 6) {
                $matricula_archivo = trim($datos[0]);
                $nombre_archivo = trim($datos[1]);
                return !($matricula_archivo === $matricula_a_eliminar && $nombre_archivo === $nombre_a_eliminar);
            }
            return true; // Si la línea no tiene el formato esperado, se conserva
        });
        file_put_contents('resultados.txt', implode("\n", $resultados_actualizados) . "\n");

        $mensaje = "Usuario '$nombre_a_eliminar' y sus resultados eliminados correctamente.";
    }
    break;

     case 'descargar_reporte':
    // Leer el contenido del archivo resultados.txt
    $resultados = file_exists('resultados.txt') ? file('resultados.txt', FILE_IGNORE_NEW_LINES) : [];
    // Crear un nombre para el archivo CSV
    $filename = "reporte_resultados_" . date('Ymd_His') . ".csv";
    // Configurar las cabeceras para descargar el archivo CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    // Crear un manejador de salida
    $output = fopen('php://output', 'w');

    // Escribir la cabecera del CSV
    fputcsv($output, ['Matrícula', 'Nombre', 'Grupo', 'Sexo', 'Fecha y Hora', 'Respuestas Correctas']);

    // Escribir los datos en formato CSV
    foreach ($resultados as $line) {
        if (!empty(trim($line))) {
            // Dividir la línea en partes usando solo la coma como delimitador
            $parts = explode(',', $line);
            if (count($parts) >= 6) {
                fputcsv($output, $parts);
            }
        }
    }
    fclose($output);
    exit;
    }
}
// Verificar si el examen está activo
$examen_activo = file_exists('examen_activo.txt') ? (int)file_get_contents('examen_activo.txt') : 0;
// Leer usuarios registrados
$usuarios_registrados = file_exists('usuarios_registrados.txt') ? file('usuarios_registrados.txt', FILE_IGNORE_NEW_LINES) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;

            /* Fondo degradado verde-blanco-azul */
            background: linear-gradient(to top right, #16a34a, #2563eb);
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            text-align: center;
        }
        button {
            margin: 5px;
            padding: 8px 12px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
 /* Botón eliminar todos (rojo) */
    button[name="accion"][value="eliminar_usuarios"] {
        background-color: #dc3545;
    }
    button[name="accion"][value="eliminar_usuarios"]:hover {
        background-color: #c82333;
    }
    /* Botón descargar reporte (verde) */
    button[name="accion"][value="descargar_reporte"] {
        background-color: #28a745;
    }
    button[name="accion"][value="descargar_reporte"]:hover {
        background-color: #218838;
    }
        .user-list {
            text-align: left;
            margin: 20px 0;
        }
        .user-list h3 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }
        .user-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        form {
            margin: 15px 0;
        }
        input[type="text"] {
            padding: 8px;
            width: 70%;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .eliminar-btn {
            background-color: #dc3545;
        }
        .eliminar-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>&#128295; Panel de AdministraciÃ³n</h1>
        <?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>
        <h2>Estado del Examen: <?= $examen_activo ? 'Activo' : 'Inactivo' ?></h2>
        <form method="post">
            <button type="submit" name="accion" value="activar">&#9989; Activar Examen</button>
            <button type="submit" name="accion" value="desactivar">&#128683; Desactivar Examen</button>
            <button type="submit" name="accion" value="eliminar_usuarios">&#128465;&#65039; Eliminar Todos los Usuarios</button>
            <button type="submit" name="accion" value="descargar_reporte">&#128229; Descargar Reporte</button>
        </form>

       <div class="user-list">
    <h3>&#129489;&#8205;&#127891; Usuarios que ya contestaron:</h3>
    <?php if (empty($usuarios_registrados)): ?>
        <p>No hay usuarios registrados aÃºn.</p>
    <?php else: ?>
        <?php foreach ($usuarios_registrados as $usuario): ?>
            <?php $datos = explode(',', $usuario); ?>
            <div class="user-item">
                <span><?= htmlspecialchars($datos[0]) ?> - <?= htmlspecialchars($datos[1]) ?> (<?= htmlspecialchars($datos[2]) ?>, <?= htmlspecialchars($datos[3]) ?>)</span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<form method="post">
    <h3>&#129529; Eliminar usuario por matrÃ­cula y nombre:</h3>
     <input type="text" name="matricula_exacta" placeholder="MatrÃ­cula exacta" required>
    <input type="text" name="nombre_exacto" placeholder="Nombre exacto" required>
    <button type="submit" name="accion" value="eliminar_usuario" class="eliminar-btn">&#129529; Eliminar Usuario</button>
</form>
        <a href="index.html">Volver al inicio</a>
    </div>
</body>
</html>
