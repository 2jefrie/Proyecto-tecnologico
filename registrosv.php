<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");

include 'conexion.php';

// Verificar si el método es POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Por favor, envía los datos mediante una solicitud POST con formato JSON."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Leer datos crudos del POST
$inputJSON = file_get_contents('php://input');

// Validar JSON
$data = json_decode($inputJSON, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        "success" => false,
        "message" => "JSON inválido o malformado."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Validar campos requeridos
if (!isset($data['productos']) || !isset($data['total']) || !isset($data['direccion'])) {
    echo json_encode([
        "success" => false,
        "message" => "Datos incompletos. Se requieren: productos, total y dirección."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Preparar datos
$productos = json_encode($data['productos'], JSON_UNESCAPED_UNICODE);
$total = floatval($data['total']);
$direccion = $conn->real_escape_string($data['direccion']);

// Insertar en la base de datos
$stmt = $conn->prepare("INSERT INTO pedidos (productos, total, direccion, fecha_pedido) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("sds", $productos, $total, $direccion);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Pedido guardado correctamente."
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al guardar el pedido: " . $stmt->error
    ], JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();
?>
