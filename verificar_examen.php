<?php
$examen_activo = file_exists('examen_activo.txt') ? (int)file_get_contents('examen_activo.txt') : 0;

header('Content-Type: application/json');
echo json_encode(['activo' => $examen_activo ? true : false]);
?>
