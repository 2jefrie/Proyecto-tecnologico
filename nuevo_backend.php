<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ELIMINAR PRODUCTO
    if (isset($_POST['delete_id'])) {
        $id = intval($_POST['delete_id']);
        $query = $conn->query("SELECT imagen FROM productos WHERE id_producto = $id");
        $row = $query->fetch_assoc();
        if ($row && file_exists($row['imagen'])) unlink($row['imagen']);

        $conn->query("DELETE FROM productos WHERE id_producto = $id");
        header("Location: nuevo.php");
        exit;
    }

    // GUARDAR NUEVO PRODUCTO
    $producto = $_POST['producto'] === 'Otro' ? $_POST['nuevoProducto'] : $_POST['producto'];
    $aroma = $_POST['aroma'];
    $existencia = $_POST['existencia'];
    $precio = floatval($_POST['precio']);

    // Subir imagen
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = uniqid() . "_" . basename($_FILES["imagen"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO productos (producto, aroma, existencia, precio, imagen) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $producto, $aroma, $existencia, $precio, $target_file);

        if ($stmt->execute()) {
            header("Location: nuevo.php?success=1");
            exit;
        } else {
            echo "Error al guardar el producto.";
        }
    } else {
        echo "Error al subir la imagen.";
    }
}
?>
