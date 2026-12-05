<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido.']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$nombre   = trim((string)($input['nombre'] ?? ''));
$correo   = trim((string)($input['correo'] ?? ''));
$telefono = trim((string)($input['telefono'] ?? ''));
$interes  = trim((string)($input['interes'] ?? ''));
$mensaje  = trim((string)($input['mensaje'] ?? ''));

if ($nombre === '' || $correo === '' || $interes === '' || $mensaje === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Completa nombre, correo, plan de interés y mensaje.']);
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'El correo electrónico no tiene un formato válido.']);
    exit;
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO contacto_mensajes (nombre, correo, telefono, interes, mensaje)
         VALUES (:nombre, :correo, :telefono, :interes, :mensaje)'
    );
    $stmt->execute([
        ':nombre'   => mb_substr($nombre, 0, 120),
        ':correo'   => mb_substr($correo, 0, 150),
        ':telefono' => mb_substr($telefono, 0, 30),
        ':interes'  => mb_substr($interes, 0, 120),
        ':mensaje'  => mb_substr($mensaje, 0, 2000),
    ]);

    echo json_encode([
        'ok' => true,
        'mensaje' => 'Solicitud registrada en MySQL. Recepción de IronForge Fitness te contactará pronto.',
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'No se pudo guardar el registro en la base de datos: ' . $e->getMessage(),
    ]);
}
