<?php
session_start();


include 'conexion.php';

// El ID de usuario sale de la sesión, nunca del formulario
$idUsuario     = (int)$_SESSION['usuario_id'];
$idPublicacion = (int)$_POST['id'];
$cantidad      = max(1, (int)($_POST['cantidad'] ?? 1));
$accion        = $_POST['accion'] ?? 'agregar';

if ($accion == 'quitar') {
    $conexion->query("UPDATE Carritos SET Cantidad = Cantidad - 1 WHERE IDUsuario = $idUsuario AND IDPublicacion = $idPublicacion");

    // Si quedó en 0, se saca del carrito
    $conexion->query("DELETE FROM Carritos WHERE IDUsuario = $idUsuario AND IDPublicacion = $idPublicacion AND Cantidad <= 0");
} 
else {
    // Si ya está en el carrito se suma la cantidad, si no se agrega
    $existe = $conexion->query("SELECT Cantidad FROM Carritos WHERE IDUsuario = $idUsuario AND IDPublicacion = $idPublicacion");

    $fila  = $conexion->query("SELECT Stock FROM Publicaciones WHERE IDPublicacion = $idPublicacion")->fetch_assoc();
    $stock = $fila['Stock'];

    $enCarrito = 0;
    if ($existe->num_rows > 0) {
        $filaCarrito = $existe->fetch_assoc();
        $enCarrito   = $filaCarrito['Cantidad'];
    }

    if ($enCarrito + $cantidad > $stock) {
        echo "<script>
        alert('No hay stock suficiente. Ya tenés $enCarrito en tu carrito y el stock disponible es $stock.');
        window.history.back();
        </script>";
        exit();
    }

    if ($existe->num_rows > 0) {
        $conexion->query("UPDATE Carritos SET Cantidad = Cantidad + $cantidad WHERE IDUsuario = $idUsuario AND IDPublicacion = $idPublicacion");
    } else {
        $conexion->query("INSERT INTO Carritos (IDUsuario, IDPublicacion, Cantidad) VALUES ($idUsuario, $idPublicacion, $cantidad)");
    }
}

header("Location: ../Carrito.php");
?>