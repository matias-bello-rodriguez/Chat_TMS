<?php
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD']!=='POST') {
    echo json_encode(['error'=>'Método no permitido']); exit;
}
$input = json_decode(file_get_contents('php://input'), true);
$msg = trim($input['message'] ?? '');
$lower = mb_strtolower($msg);

$reply = null;
if (strpos($lower,'combustible')!==false) {
    $reply = 'Puedes revisar consumo en Reportes -> Consumo combustible.';
} elseif (strpos($lower,'costos')!==false) {
    $reply = 'Para costos por viaje ve a Reportes -> Costos por viaje.';
} elseif (strpos($lower,'ayuda')!==false) {
    $reply = 'Comandos: /help /viaje /reporte /clear. Ejemplo: escribe "crear viaje".';
}

if (!$reply) {
    // Simular futura IA
    $reply = 'Backend recibió: "'.$msg.'". Aún no tengo IA conectada.';
}

echo json_encode(['reply'=>$reply]);