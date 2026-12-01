<?php
// Este archivo solo prepara los datos: no muestra nada en pantalla.
// Antes hay que incluir auth.php y conexion.php

$idUsuario = (int)$_SESSION['usuario_id'];
$id        = (int)($_POST['id'] ?? 0);
$cantidad  = max(1, (int)($_POST['cantidad'] ?? 1));

// ---- Qué se compra: un solo producto (si llega un id) o todo el carrito ----
if ($id > 0) {
    // Comprar ahora: un solo producto
    $sql = "SELECT p.IDPublicacion, p.Precio, p.imagen, pr.Nombre as Producto, $cantidad as Cantidad
            from Publicaciones as p
            inner join Productos as pr on p.IDProducto = pr.IDProducto
            where p.IDPublicacion = $id and p.Estado = 'Activa'";
} else {
    // Comprar carrito: todo lo que hay en el carrito
    $sql = "SELECT p.IDPublicacion, p.Precio, p.imagen, pr.Nombre as Producto, c.Cantidad
            from Carritos as c
            inner join Publicaciones as p on c.IDPublicacion = p.IDPublicacion
            inner join Productos as pr on p.IDProducto = pr.IDProducto
            where c.IDUsuario = $idUsuario and p.Estado = 'Activa'";
}
$resultado = $conexion->query($sql);

// ---- Total a pagar ----
$total = 0;
while ($p = $resultado->fetch_assoc()) {
    $total += $p['Precio'] * $p['Cantidad'];
}
$resultado->data_seek(0); // volvemos al principio para que la página pueda recorrer los productos de nuevo