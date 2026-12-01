<?php
session_start();

// Este archivo vive dentro de /php, por eso no usamos auth.php (su redirect es relativo a la raíz)
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../IniciarSesion.php");
    exit();
}
// Solo se procesa si viene del formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../Carrito.php");
    exit();
}

include 'conexion.php';

// El ID de usuario sale de la sesión, nunca del formulario
$idUsuario     = (int)$_SESSION['usuario_id'];
$idPublicacion = (int)$_POST['id'];
$cantidad      = max(1, (int)($_POST['cantidad'] ?? 1));
$accion        = $_POST['accion'] ?? 'agregar';

if ($accion == 'quitar') {
    $conexion->query("DELETE FROM Carritos WHERE IDUsuario = $idUsuario AND IDPublicacion = $idPublicacion");
} else {
    // Si ya está en el carrito se suma la cantidad, si no se agrega
    $existe = $conexion->query("SELECT IDRegistro FROM Carritos WHERE IDUsuario = $idUsuario AND IDPublicacion = $idPublicacion");

    if ($existe->num_rows > 0) {
        $conexion->query("UPDATE Carritos SET Cantidad = Cantidad + $cantidad WHERE IDUsuario = $idUsuario AND IDPublicacion = $idPublicacion");
    } else {
        $conexion->query("INSERT INTO Carritos (IDUsuario, IDPublicacion, Cantidad) VALUES ($idUsuario, $idPublicacion, $cantidad)");
    }
}

header("Location: ../Carrito.php");
?>