<?php
include 'php/auth.php';
include 'php/conexion.php';
include 'php/LogicaPago.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito - MarketGo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/carrito.css">
</head>
<body>
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="carrito-layout">
        <h1>Mi Carrito</h1>

        <?php if ($resultado->num_rows == 0) { ?>
            <p>Tu carrito está vacío.</p>
            <a href="CatalogoProductos.php" class="boton-negro">Explorar productos</a>
        <?php } else { ?>

            <?php while ($p = $resultado->fetch_assoc()) {
                $imagen = $p['imagen'] ? $p['imagen'] : 'img/perfil.png';
            ?>
                <div class="item">
                    <img src="./<?php echo htmlspecialchars($imagen); ?>" alt="<?php echo htmlspecialchars($p['Producto']); ?>">
                    <div class="item-info">
                        <div class="item-nombre"><?php echo htmlspecialchars($p['Producto']); ?></div>
                        <div class="item-gris">Cantidad: <?php echo $p['Cantidad']; ?></div>
                        <div class="item-precio">$ <?php echo number_format($p['Precio'] * $p['Cantidad'], 0, ',', '.'); ?></div>
                    </div>
                    <form action="php/logicaCarrito.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $p['IDPublicacion']; ?>">
                        <input type="hidden" name="accion" value="quitar">
                        <button type="submit" class="boton-quitar">Quitar</button>
                    </form>
                </div>
            <?php } ?>

            <div class="total">Total: $ <?php echo number_format($total, 0, ',', '.'); ?></div>

            <form action="Pago.php" method="POST">
                <button type="submit" class="boton-negro">Comprar carrito</button>
            </form>

        <?php } ?>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>