<?php
include "php/auth.php";
include 'php/conexion.php';

// El id viene por la URL (Producto.php?id=5)
$id = (int)($_GET['id'] ?? 0);

$sql = "SELECT p.IDProducto, p.Precio, p.Stock, p.Descripcion, p.imagen, pr.Nombre AS Producto, c.Nombre AS Categoria, u.Nombre AS Vendedor, u.Apellido, round(AVG(r.Calificacion), 1) AS Promedio, count(r.Calificacion) AS Cantidad
        FROM Publicaciones AS p
        INNER JOIN Productos AS pr ON p.IDProducto = pr.IDProducto
        INNER JOIN Categorias AS c ON pr.IDCategoria = c.IDCategoria
        INNER JOIN Usuarios AS u ON p.IDUsuario = u.IDUsuario
        LEFT JOIN Resenas AS r ON r.IDPublicacion = p.IDPublicacion
        WHERE p.IDPublicacion = $id AND p.Estado IN ('Activa', 'SinStock')
        GROUP BY p.IDPublicacion, pr.Nombre, c.Nombre, u.Nombre, u.Apellido";
$resultado = $conexion->query($sql);
$p = $resultado->fetch_assoc();

// Si el id no existe o la publicación fue eliminada, volvemos al catálogo
if (!$p) {
    header("Location: CatalogoProductos.php");
    exit();
}

// Características del producto (tabla Detalles)
$idProducto = (int)$p['IDProducto'];
$detalles = $conexion->query("SELECT Titulo, Descripcion FROM Detalles WHERE IDProducto = $idProducto");

$imagen = !empty($p['imagen']) ? $p['imagen'] : 'img/perfil.png';

// Reseñas de todos los usuarios, la más nueva primero
$sql = "SELECT r.Calificacion, r.Texto, r.Fecha, u.Nombre, u.Apellido
        from Resenas as r
        inner join Usuarios as u on r.IDUsuario = u.IDUsuario
        where r.IDPublicacion = $id
        order by r.IDResena desc";
$resenas = $conexion->query($sql);
