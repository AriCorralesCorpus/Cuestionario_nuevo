<?php
date_default_timezone_set('America/Mexico_City');
session_start();

// Verificar si el examen está activo
$examen_activo = file_exists('examen_activo.txt') ? (int)file_get_contents('examen_activo.txt') : 0;
if (!$examen_activo) {
    die("<h1>El cuestionario está desactivado.</h1><a href='index.html'>Volver</a>");
}

// Obtener matr�cula, nombre, grupo y sexo del formulario inicial
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['matricula'])) {
        $_SESSION['matricula'] = $_POST['matricula'];
    }
    if (isset($_POST['nombre'])) {
        $_SESSION['nombre'] = $_POST['nombre'];
    }
    if (isset($_POST['grupo'])) {
        $_SESSION['grupo'] = $_POST['grupo'];
    }
    if (isset($_POST['sexo'])) {
        $_SESSION['sexo'] = $_POST['sexo'];
    }
    $matricula = $_SESSION['matricula'] ?? '';
    $nombre = $_SESSION['nombre'] ?? '';
    $grupo = $_SESSION['grupo'] ?? '';
    $sexo = $_SESSION['sexo'] ?? '';
} else {
    header('Location: index.html');
    exit;
}

// Verificar si el usuario ya respondi�
$usuarios_registrados = file_exists('usuarios_registrados.txt') ? file('usuarios_registrados.txt', FILE_IGNORE_NEW_LINES) : [];
if (in_array("$matricula,$nombre,$grupo,$sexo", $usuarios_registrados)) {
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Redirigiendo</title>
        <script>
            alert('Ya respondiste el cuestionario. Espera a que el admin elimine los registros.');
            window.location.href = 'index.html';
        </script>
    </head>
    <body></body>
    </html>
    ";
    exit;
}

// Array con los reactivos
$reactivos = [
    [
        "pregunta" => "Desarrolle el siguiente ejercicio  4x^3 - 2x^2y + 6xy - 2x^3 - 2xy + 3xy^2 y elija la opción que muestra la respuesta correcta:",
        "opciones" => [
            "2x^3 − 2x^2y + 4xy + 3xy^2",
            "4x^3 + x^2y + 8xy + 3y^2",
            "6x^3 + 6xy + xy^2 − 2xy",
            "2x^3 + 2x^2y − 4xy + 3xy^2"
        ],
        "correcta" => 0
    ],
    [
        "pregunta" => "De 3x + 2y - 5 restar -4x + y - 3",
        "opciones" => [
            "-x + 3y - 2",
            "-x - y − 8",
            "7x + y − 2",
            "-x + 3y + 8"
        ],
        "correcta" => 2
    ],
    [
        "pregunta" => "Resuelva la siguiente operación con fracciones 5/4 + 1/3 =",
        "opciones" => ["6/7", "6/12", "7/12", "19/12"],
        "correcta" => 3
    ],
    [
        "pregunta" => "Resuelva la siguiente operación con fracciones 5/4 - 1/3 =",
        "opciones" => ["4/7", "11/12", "3/4", "−11/12"],
        "correcta" => 1
    ],
    [
        "pregunta" => "Resuelva la siguiente multiplicación de monomios 2x^2y * 3x^3y =",
        "opciones" => ["6x^3y^2", "6x^5y^2", "6x^52y", "6x^32y"],
        "correcta" => 1
    ],
    [
        "pregunta" => "Encuentre el valor final del siguiente ejercicio 12x + 4 [6 - (3x + 2)]",
        "opciones" => ["15x + 26", "24x + 26", "16", "−36x^2 + 16"],
        "correcta" => 2
    ],
    [
        "pregunta" => "Despejar la constante de los gases ideales (R) de la siguiente ecuación PV=nRT",
        "opciones" => [
            "R = PV / nT",
            "R = PV / nTR",
            "R = PV − n / T",
            "R = PV − nT"
        ],
        "correcta" => 0
    ],
    [
        "pregunta" => "Identifique las Unidades del Sistema Internacional:",
        "opciones" => [
            "Kg, m, A, mol, °C, Volt, Pascal",
            "m, s, g, cd, K, mol, atm",
            "m, s, Kg, A, cd, mol, K",
            "°C, g, s, A, Watt, Volt, Kg"
        ],
        "correcta" => 1
    ],
    [
        "pregunta" => "Indique la notación científica de las siguientes dos cantidades 1370000 y 0.0000405",
        "opciones" => [
            "13.7 ×10^5 y 40.5 ×10^-6",
            "1.37 ×10^6 y 40.5 ×10^-6",
            "137 ×10^4 y 405 ×10^-4",
            "1.37 ×10^6 y 4.05 ×10^-5"
        ],
        "correcta" => 3
    ],
    [
        "pregunta" => "Realice la siguiente conversión de unidades para velocidad 45 km/h a m/s",
        "opciones" => ["45000 m/s", "0.0045 m/s", "12.5 m/s", "22.5 m/s"],
        "correcta" => 2
    ],
    [
        "pregunta" => "El siguiente vector está en coordenadas polares (5, 143°), encontrar sus componentes en 'x' y en 'y':",
        "opciones" => ["−3,−4", "3,4", "4,−3", "−4,3"],
        "correcta" => 3
    ],
    [
        "pregunta" => "¿Qué establece el teorema de Pitágoras?",
        "opciones" => ["El perímetro de un triángulo", "La suma de ángulos interiores", "a + b = c", "a^2 + b^2 = c^2"],
        "correcta" => 3
    ],
    [
        "pregunta" => "¿Qué razón trigonométrica se define como 'cateto opuesto entre hipotenusa'?",
        "opciones" => ["seno Θ", "coseno Θ", "tan Θ", "cosecante Θ"],
        "correcta" => 0
    ],
    [
        "pregunta" => "¿Cuántos grados tiene un triángulo rectángulo en su ángulo recto?",
        "opciones" => ["60°", "30°", "90°", "45°"],
        "correcta" => 2
    ],
    [
        "pregunta" => "Si un triángulo tiene un ángulo recto, ¿cómo se llama el lado opuesto a ese ángulo?",
        "opciones" => ["Cateto adyacente", "Hipotenusa", "Cateto opuesto", "Altura"],
        "correcta" => 1
    ],
    [
        "pregunta" => "¿Cuál es la suma de los tres ángulos interiores de cualquier triángulo?",
        "opciones" => ["180°", "360°", "120°", "240°"],
        "correcta" => 0
    ],
    [
        "pregunta" => "¿Cuál es la media (promedio) de los datos: 4, 8, 6, 10, 2?",
        "opciones" => ["5", "6", "7", "8"],
        "correcta" => 1
    ],
    [
        "pregunta" => "¿Qué es una variable cualitativa?",
        "opciones" => [
            "Una variable que se mide numéricamente",
            "Una variable que es siempre positiva",
            "Una variable que sólo toma valores enteros",
            "Una variable que describe características o cualidades"
        ],
        "correcta" => 3
    ],
    [
        "pregunta" => "¿Qué instrumento se utiliza para medir longitudes pequeñas con gran precisión?",
        "opciones" => ["Regla", "Micrómetro", "Cinta métrica", "Balanza"],
        "correcta" => 1
    ],
    [
        "pregunta" => "Si un objeto mide 12.5 cm, ¿cuántos milímetros mide?",
        "opciones" => ["125 mm", "12.5 mm", "1.25 mm", "0.125 mm"],
        "correcta" => 0
    ],
    [
        "pregunta" => "Símbolo de una resistencia eléctrica",
        "opciones" => [
            "<img src='imagenes/a.jpg' alt='Opción A' width='50'>",
            "<img src='imagenes/b.jpg' alt='Opción B' width='50'>",
            "<img src='imagenes/c.jpg' alt='Opción C' width='50'>",
            "<img src='imagenes/d.jpg' alt='Opción D' width='50'>"
        ],
        "correcta" => 2
    ],
    [
        "pregunta" => "¿Qué es un algoritmo?",
        "opciones" => [
            "Un tipo de computadora",
            "Un error en el código",
            "Un conjunto de instrucciones ordenadas para resolver un problema",
            "Un lenguaje de programación"
        ],
        "correcta" => 2
    ],
    [
        "pregunta" => "¿Cuál es la extensión común de un archivo de código en Python?",
        "opciones" => [".py", ".exe", ".doc", ".txt"],
        "correcta" => 0
    ],
    [
        "pregunta" => "¿Qué es un bucle (loop) en programación?",
        "opciones" => [
            "Una función que se llama a sí misma",
            "Un error en el código",
            "Un conjunto de instrucciones que se ejecutan repetidamente",
            "Un comentario largo"
        ],
        "correcta" => 2
    ],
    [
        "pregunta" => "¿Qué significa 'compilar' un programa?",
        "opciones" => [
            "Ejecutar el programa directamente",
            "Traducir código fuente a lenguaje máquina para que la computadora lo entienda",
            "Escribir el código en un editor de texto",
            "Guardar el archivo en una carpeta"
        ],
        "correcta" => 1
    ],
    [
        "pregunta" => "¿Qué es un 'bug' en programación?",
        "opciones" => [
            "Un programa terminado",
            "Un error o fallo en código",
            "Un tipo de variable",
            "Un lenguaje de programación"
        ],
        "correcta" => 1
    ],
    [
        "pregunta" => "¿Qué es un navegador web?",
        "opciones" => [
            "Un programa para editar fotos",
            "Una aplicación para enviar correos electrónicos",
            "Un sistema operativo",
            "Un software para acceder a páginas de internet"
        ],
        "correcta" => 3
    ],
    [
        "pregunta" => "¿Qué es un 'archivo adjunto' en un correo electrónico?",
        "opciones" => [
            "Un mensaje de texto",
            "Un enlace a una página web",
            "Un documento o archivo que se envía junto con el correo",
            "Un contacto guardado"
        ],
        "correcta" => 2
    ],
    [
        "pregunta" => "¿Qué significa 'URL'?",
        "opciones" => [
            "Unidad de Red Local",
            "Uniform Resource Locator (localizador uniforme de recursos)",
            "Usuario Registrado en Línea",
            "Unidad de Recursos Lógicos"
        ],
        "correcta" => 1
    ],
    [
        "pregunta" => "¿Qué significa IP en redes?",
        "opciones" => [
            "Internet Protocol (Protocolo de Internet)",
            "Internet Page",
            "Internal Program",
            "Input Process"
        ],
        "correcta" => 0
    ]
];

// Aleatorizar los reactivos

// Procesar las respuestas si se enviaron
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['respuestas'])) {
    $respuestasUsuario = $_POST['respuestas'];
    $correctas = 0;
    $total = count($reactivos);

    foreach ($reactivos as $i => $reactivo) {
        $respuestaUsuario = $respuestasUsuario[$i] ?? -1;
        $respuestaCorrecta = $reactivo['correcta'];
        $esCorrecta = ($respuestaUsuario == $respuestaCorrecta);
        if ($esCorrecta) {
            $correctas++;
        }
    }

    // Obtener la fecha y hora actual
$fechaHora = date('Y-m-d H:i:s');

// Guardar el reporte y registrar al usuario
$reporte = "$matricula,$nombre,$grupo,$sexo,$fechaHora,$correctas/$total\n";
file_put_contents('resultados.txt', $reporte, FILE_APPEND);
file_put_contents('usuarios_registrados.txt', "$matricula,$nombre,$grupo,$sexo\n", FILE_APPEND);

// Frases motivacionales
$frases = [
    "&#127881; Excelente trabajo, sigue esforz�ndote cada d�a!",
    "&#127881; Lo lograste! El aprendizaje es un viaje, no un destino.",
    "&#127881; Muy bien! Cada paso te acerca m�s a tus metas.",
    "&#127881; Felicidades! Recuerda que el esfuerzo siempre tiene recompensa.",
    "&#127881; Gran trabajo! Nunca dejes de creer en ti."
];
$fraseMotivacional = $frases[array_rand($frases)];

// Mensaje de depuraci�n
error_log("Resultado guardado: $reporte");

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Resultado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to top right, #28a745, #007BFF);
        }
        .container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.15);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        h1 {
            margin-bottom: 20px;
            color: #007BFF;
        }
        p {
            font-size: 18px;
            margin: 8px 0;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background-color: #28a745;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s ease;
        }
        a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>Resultado</h1>
        <p><strong>Matrícula:</strong> $matricula</p>
        <p><strong>Nombre:</strong> $nombre</p>
        <p><strong>Grupo:</strong> $grupo</p>
        <p><strong>Sexo:</strong> $sexo</p>
        
<p><em>" . $fraseMotivacional . "</em></p>
        <a href='index.html'>&#128281; Volver al inicio</a>
    </div>
</body>
</html>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuestionario</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
 body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to top right, #28a745, #007BFF);
        }
        #cuestionarioForm {
            display: none;
        }
        .pregunta-container {
            display: none;
margin-bottom: 20px;
        }
        .pregunta-container.active {
            display: block;
        }
fieldset {
        border: none; /* quita el borde feo */
        padding: 15px;
    }

    legend {
        font-weight: bold;
        margin-bottom: 12px; /* separaci�n entre la pregunta y respuestas */
        display: block;
    }

    label {
        display: block;
        margin-bottom: 8px; /* separaci�n entre cada respuesta */
    }
        .navegacion {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cuestionario</h1>
        <form id="cuestionarioForm" method="post" onsubmit="return validarRespuestas()">
            <?php foreach ($reactivos as $i => $reactivo): ?>
                <div class="pregunta-container" data-indice-original="<?= $i ?>" id="pregunta-<?= $i ?>">
                    <fieldset>
                        <legend><?= htmlspecialchars($reactivo['pregunta']) ?></legend>
                        <?php foreach ($reactivo['opciones'] as $j => $opcion): ?>
                            <label>
                                <input type="radio" name="respuestas[<?= $i ?>]" value="<?= $j ?>">
                                <?= $opcion ?>
                            </label><br>
                        <?php endforeach; ?>
                    </fieldset>
                </div>
            <?php endforeach; ?>
            <div class="navegacion">
                <button type="button" id="anteriorBtn" onclick="mostrarPregunta(-1)">Anterior</button>
                <button type="button" id="siguienteBtn" onclick="mostrarPregunta(1)">Siguiente</button>
                <button type="submit" id="enviarBtn" style="display: none;">Enviar Respuestas</button>
            </div>
        </form>
    </div>
    <script>
        // Array de reactivos en JavaScript
        const reactivos = <?php echo json_encode($reactivos); ?>;

        // Aleatorizar los reactivos
        const reactivosAleatorios = aleatorizarReactivos();

        // Función para aleatorizar los reactivos
        function aleatorizarReactivos() {
            return [...reactivos].sort(() => Math.random() - 0.5);
        }

        // Obtener los contenedores de preguntas
        const preguntas = document.querySelectorAll('.pregunta-container');
        const preguntasAleatorias = [...preguntas].sort(() => Math.random() - 0.5);

        // Mostrar las preguntas en orden aleatorio
        const container = document.querySelector('.container form');
        preguntasAleatorias.forEach((pregunta, index) => {
            container.appendChild(pregunta);
            pregunta.id = `pregunta-${index}`;
        });

        // Lógica para mostrar preguntas
        let preguntaActual = 0;
        function mostrarPregunta(direccion) {
            preguntasAleatorias[preguntaActual].classList.remove('active');
            preguntaActual += direccion;
            if (preguntaActual < 0) {
                preguntaActual = 0;
            } else if (preguntaActual >= preguntasAleatorias.length) {
                preguntaActual = preguntasAleatorias.length - 1;
            }
            preguntasAleatorias[preguntaActual].classList.add('active');
            // Mostrar u ocultar botones de navegación
            document.getElementById('anteriorBtn').style.display = preguntaActual === 0 ? 'none' : 'inline-block';
            document.getElementById('siguienteBtn').style.display = preguntaActual === preguntasAleatorias.length - 1 ? 'none' : 'inline-block';
            document.getElementById('enviarBtn').style.display = preguntaActual === preguntasAleatorias.length - 1 ? 'inline-block' : 'none';
        }

        function validarRespuestas() {
            let todasRespondidas = true;
            const inputs = document.querySelectorAll('input[type="radio"]:checked');
            if (inputs.length !== preguntasAleatorias.length) {
                alert('Por favor, responde todas las preguntas antes de enviar.');
                todasRespondidas = false;
            }
            return todasRespondidas;
        }

        // Mostrar la primera pregunta al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('cuestionarioForm').style.display = 'block';
            preguntasAleatorias[preguntaActual].classList.add('active');
        });
    </script>
</body>
</html>
