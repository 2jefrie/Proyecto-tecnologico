<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Datos de conexión
$host = "localhost";
$user = "root"; // Cambiar si usas otro usuario
$pass = "";     // Cambiar si tu MySQL tiene contraseña
$db = "day_fresh";

// Conectar a la base de datos
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos."]);
    exit;
}

// Leer datos del cuerpo de la petición
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Validar datos recibidos
if (!isset($data["productos"]) || !isset($data["total"]) || !isset($data["direccion"])) {
    echo json_encode(["success" => false, "message" => "Faltan datos obligatorios."]);
    exit;
}

$productos = json_encode($data["productos"], JSON_UNESCAPED_UNICODE);
$total = floatval($data["total"]);
$direccion = $conn->real_escape_string($data["direccion"]);

// Insertar en la base de datos
$stmt = $conn->prepare("INSERT INTO pedidos (productos, total, direccion) VALUES (?, ?, ?)");
$stmt->bind_param("sds", $productos, $total, $direccion);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Pedido guardado correctamente."]);
} else {
    echo json_encode(["success" => false, "message" => "Error al guardar el pedido: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>
