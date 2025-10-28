<?php
include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);

    if (empty($nombre) || empty($correo) || empty($contrasena)) {
        echo "<script>alert('Todos los campos son obligatorios'); window.history.back();</script>";
        exit;
    }

    if (strlen($contrasena) < 6) {
        echo "<script>alert('La contraseña debe tener al menos 6 caracteres'); window.history.back();</script>";
        exit;
    }

    // Encriptar contraseña
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Verificar si el correo ya existe
    $verificar = $conn->prepare("SELECT correo FROM usuarios WHERE correo = ?");
    $verificar->bind_param("s", $correo);
    $verificar->execute();
    $resultado = $verificar->get_result();

    if ($resultado->num_rows > 0) {
        echo "<script>alert('El correo ya está registrado'); window.history.back();</script>";
        exit;
    }

    // Insertar nuevo usuario
    $sql = $conn->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
    $sql->bind_param("sss", $nombre, $correo, $hash);

    if ($sql->execute()) {
        echo "
        <html>
        <body style='font-family: Arial; text-align:center; margin-top:50px;'>
            <h2>✅ Registro exitoso</h2>
            <p>Bienvenido <b>$nombre</b></p>
            <a href='login.html'>Ir al inicio de sesión</a>
        </body>
        </html>
        ";
    } else {
        echo "<script>alert('Error al registrar el usuario'); window.history.back();</script>";
    }

    $sql->close();
    $conn->close();
}
?>
