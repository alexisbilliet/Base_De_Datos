<?php
include 'php/auth.php';
include 'php/conexion.php';
include 'php/LogicaHistorial.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de compras - MarketGo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/historial.css">
</head>
<body>
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="historial-layout">
        <h1>Historial de compras</h1>

        <?php if ($compras->num_rows == 0) { ?>
            <p>Todavía no hiciste ninguna compra.</p>
            <a href="CatalogoProductos.php" class="boton-negro">Explorar productos</a>
        <?php } else { ?>

            <?php while ($c = $compras->fetch_assoc()) {
                if ($c['Tipo'] == 'credito') {
                    $metodo = 'Tarjeta';
                } else {
                    $metodo = 'Efectivo';
                }

                // Los productos de esta compra
                $sql = "SELECT d.IDPublicacion, d.Cantidad, d.PrecioPagado, p.imagen, pr.Nombre as Producto, r.Calificacion, r.Texto as Resena
                        from DetallesCompras as d
                        inner join Publicaciones as p on d.IDPublicacion = p.IDPublicacion
                        inner join Productos as pr on p.IDProducto = pr.IDProducto
                        left join Resenas as r on r.IDPublicacion = d.IDPublicacion and r.IDUsuario = $idUsuario
                        where d.IDCompra = " . $c['IDCompra'];
                $detalles = $conexion->query($sql);
            ?>
                <div class="compra">
                    <div class="compra-cabecera">
                        <span>Compra #<?php echo $c['IDCompra']; ?> - <?php echo date('d/m/Y', strtotime($c['Fecha'])); ?></span>
                        <span><?php echo $metodo; ?></span>
                    </div>

                    <?php while ($d = $detalles->fetch_assoc()) {
                        $imagen = $d['imagen'] ? $d['imagen'] : 'img/perfil.png';
                    ?>
                        <div class="compra-item">
                            <img src="./<?php echo htmlspecialchars($imagen); ?>" alt="<?php echo htmlspecialchars($d['Producto']); ?>">
                            <div class="compra-info">
                                <div class="compra-nombre"><?php echo htmlspecialchars($d['Producto']); ?></div>
                                <div class="compra-gris">Cantidad: <?php echo $d['Cantidad']; ?></div>
                                <div class="compra-precio">$ <?php echo number_format($d['PrecioPagado'] * $d['Cantidad'], 0, ',', '.'); ?></div>
                            </div>
                        </div>
                        <div class="compra-resena">
                        <?php if ($d['Calificacion'] === null) 
                            { ?>
                            <form method="POST" action="HistorialCompras.php">
                                <input type="hidden" name="idpublicacion" value="<?php echo $d['IDPublicacion']; ?>">
                                <select name="calificacion" required>
                                    <option value="" disabled selected>Calificación</option>
                                    <option value="5">5 estrellas</option>
                                    <option value="4">4 estrellas</option>
                                    <option value="3">3 estrellas</option>
                                    <option value="2">2 estrellas</option>
                                    <option value="1">1 estrella</option>
                                </select>
                                <input type="text" name="texto" placeholder="Escribí tu reseña (opcional)" maxlength="200">
                                <button type="submit" class="boton-negro">Reseñar</button>
                            </form>
                        <?php } 
                        else 
                        { ?>
                            <div class="compra-gris">Tu reseña: <?php echo str_repeat('★', (int)$d['Calificacion']); ?> (<?php echo (int)$d['Calificacion']; ?>/5)</div>
                            <?php if ($d['Resena'] != '') { ?>
                                <div class="compra-gris"><?php echo htmlspecialchars($d['Resena']); ?></div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                    <?php } ?>

                    <div class="compra-total">Total: $ <?php echo number_format($c['CostoTotal'], 0, ',', '.'); ?></div>
                </div>
            <?php } ?>

        <?php } ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>