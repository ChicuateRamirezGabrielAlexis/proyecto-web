<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$nombre  = trim((string)($input['nombre'] ?? ''));
$correo  = trim((string)($input['correo'] ?? ''));
$asunto  = trim((string)($input['asunto'] ?? ''));
$mensaje = trim((string)($input['mensaje'] ?? ''));

if ($nombre === '' || $correo === '' || $asunto === '' || $mensaje === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Todos los campos son obligatorios.']);
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Ingresa un correo electrónico válido.']);
    exit;
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO contacto_mensajes (nombre, correo, asunto, mensaje) VALUES (:nombre, :correo, :asunto, :mensaje)'
    );
    $stmt->execute([
        ':nombre'  => mb_substr($nombre, 0, 120),
        ':correo'  => mb_substr($correo, 0, 150),
        ':asunto'  => mb_substr($asunto, 0, 150),
        ':mensaje' => mb_substr($mensaje, 0, 2000),
    ]);

    echo json_encode(['ok' => true, 'mensaje' => 'Tu mensaje fue enviado y guardado en MySQL correctamente.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error al guardar el mensaje: ' . $e->getMessage()]);
}
