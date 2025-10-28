<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "day_fresh";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Error al conectar a la base de datos."]));
}
?>
