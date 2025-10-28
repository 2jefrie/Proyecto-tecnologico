<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$user = "root";
$pass = "";
$db = "day_fresh";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Error de conexión: " . $conn->connect_error]);
    exit;
}

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!is_array($data)) {
    echo json_encode(["success" => false, "message" => "Error al procesar los datos JSON."]);
    exit;
}

// Campos obligatorios
$productos = $data["productos"] ?? null;
$total = $data["total"] ?? null;
$direccion = isset($data["direccion"]) ? trim($data["direccion"]) : null;

if (empty($productos) || !is_array($productos) || $total === null || $direccion === "") {
    echo json_encode(["success" => false, "message" => "Campos incompletos."]);
    exit;
}

// Validar cada producto
foreach ($productos as $p) {
    if (!isset($p["nombre"], $p["precio"], $p["cantidad"], $p["id"])) {
        echo json_encode(["success" => false, "message" => "Algún producto tiene datos incompletos."]);
        exit;
    }
}

// Insertar en la base de datos
$productos_json = json_encode($productos, JSON_UNESCAPED_UNICODE);
$total = floatval($total);
$direccion = $conn->real_escape_string($direccion);

$stmt = $conn->prepare("INSERT INTO pedidos (productos, total, direccion) VALUES (?, ?, ?)");
$stmt->bind_param("sds", $productos_json, $total, $direccion);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "✅ Pedido guardado correctamente."]);
} else {
    echo json_encode(["success" => false, "message" => "❌ Error al guardar: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
