<?php
session_start();

// Este archivo vive dentro de /php, por eso no usamos auth.php (su redirect es relativo a la raíz)
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../IniciarSesion.php");
    exit();
}
// Solo se procesa si viene del formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../CatalogoProductos.php");
    exit();
}

include 'conexion.php';
include 'LogicaPago.php'; // nos deja listos $resultado, $total, $id y $idUsuario

// Solo se aceptan 2 métodos de pago
$metodo = 'efectivo';
if ($_POST['metodo'] == 'credito') {
    $metodo = 'credito';
}

// Si no hay nada para comprar, volvemos al catálogo
if ($resultado->num_rows == 0) {
    header("Location: ../CatalogoProductos.php");
    exit();
}

// Si algún producto pide más cantidad que el stock, no se compra
while ($p = $resultado->fetch_assoc()) {
    $fila = $conexion->query("SELECT Stock FROM Publicaciones WHERE IDPublicacion = " . (int)$p['IDPublicacion'])->fetch_assoc();

    if ($p['Cantidad'] > $fila['Stock']) {
        echo "<script>
        alert('No hay stock suficiente de alguno de los productos.');
        window.location.href = '../Carrito.php';
        </script>";
        exit();
    }
}
$resultado->data_seek(0); // volvemos al principio para recorrer los productos de nuevo

$fecha = date('Y-m-d');

// 1) Medio de pago de esta compra
$conexion->query("INSERT INTO MediosDePago (Tipo) VALUES ('$metodo')");
$idMedio = $conexion->insert_id;

// 2) Compra
$conexion->query("INSERT INTO Compras (IDUsuario, CostoTotal, IDMedioDePago, Fecha) VALUES ($idUsuario, $total, $idMedio, '$fecha')");
$idCompra = $conexion->insert_id;

// 3) Por cada producto: guardar el detalle y descontar el stock
while ($p = $resultado->fetch_assoc()) {
    $idPublicacion = (int)$p['IDPublicacion'];
    $cant          = (int)$p['Cantidad'];
    $precio        = $p['Precio'];

    $conexion->query("INSERT INTO DetallesCompras (IDCompra, IDPublicacion, Cantidad, PrecioPagado) VALUES ($idCompra, $idPublicacion, $cant, $precio)");
    $conexion->query("UPDATE Publicaciones SET Stock = Stock - $cant WHERE IDPublicacion = $idPublicacion");
}

// 4) Las publicaciones que quedaron en 0 pasan a SinStock
$conexion->query("UPDATE Publicaciones SET Estado = 'SinStock' WHERE Stock = 0 AND Estado = 'Activa'");

// 5) Si compró el carrito, lo vaciamos
if ($id == 0) {
    $conexion->query("DELETE FROM Carritos WHERE IDUsuario = $idUsuario");
}

echo "<script>
alert('¡Compra realizada con éxito!');
window.location.href = '../home.php';
</script>";
?>