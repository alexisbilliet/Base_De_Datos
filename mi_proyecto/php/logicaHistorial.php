<?php

$idUsuario = (int)$_SESSION['usuario_id'];

// ---- Guardar una reseña (viene del formulario del historial) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPublicacion = (int)$_POST['idpublicacion'];
    $calificacion  = (int)$_POST['calificacion'];
    $texto         = $conexion->real_escape_string(trim($_POST['texto']));
    $fecha         = date('Y-m-d');

    // Solo puede reseñar si compró ese producto
    $compro = $conexion->query("SELECT d.IDDetalle
            from DetallesCompras as d
            inner join Compras as c on d.IDCompra = c.IDCompra
            where c.IDUsuario = $idUsuario and d.IDPublicacion = $idPublicacion");

    // Solo puede reseñar una vez cada producto
    $yaReseno = $conexion->query("SELECT IDResena FROM Resenas WHERE IDUsuario = $idUsuario AND IDPublicacion = $idPublicacion");

    if ($compro->num_rows > 0 && $yaReseno->num_rows == 0) {
        $conexion->query("INSERT INTO Resenas (IDUsuario, IDPublicacion, Texto, Fecha, Calificacion) VALUES ($idUsuario, $idPublicacion, '$texto', '$fecha', $calificacion)");
    }

    // Volvemos a la página para que al actualizar no se reenvíe el formulario
    header("Location: HistorialCompras.php");
    exit();
}

// ---- Todas las compras del usuario, la más nueva primero ----
$sql = "SELECT c.IDCompra, c.CostoTotal, c.Fecha, m.Tipo
        from Compras as c
        inner join MediosDePago as m on c.IDMedioDePago = m.IDMedioDePago
        where c.IDUsuario = $idUsuario
        order by c.IDCompra desc";
$compras = $conexion->query($sql);