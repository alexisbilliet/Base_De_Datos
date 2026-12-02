<?php
include 'php/auth.php';
include 'php/conexion.php';
include 'php/LogicaPago.php';

// Si no hay nada para comprar, volvemos al catálogo
if ($resultado->num_rows == 0) {
    header("Location: CatalogoProductos.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar compra - MarketGo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/carrito.css">
</head>
<body>
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="carrito-layout">
        <h1>Finalizar compra</h1>

        <?php while ($p = $resultado->fetch_assoc()) {
            $imagen = !empty($p['imagen']) ? $p['imagen'] : 'img/perfil.png';
        ?>
            <div class="item">
                <img src="./<?php echo htmlspecialchars($imagen); ?>" alt="<?php echo htmlspecialchars($p['Producto']); ?>">
                <div class="item-info">
                    <div class="item-nombre"><?php echo htmlspecialchars($p['Producto']); ?></div>
                    <div class="item-gris">Cantidad: <?php echo $p['Cantidad']; ?></div>
                    <div class="item-precio">$ <?php echo number_format($p['Precio'] * $p['Cantidad'], 0, ',', '.'); ?></div>
                </div>
            </div>
        <?php } ?>

        <div class="total">Total: $ <?php echo number_format($total, 0, ',', '.'); ?></div>

        <form action="php/logicaComprar.php" method="POST">
            <!-- id = 0 significa que se compra todo el carrito -->
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="cantidad" value="<?php echo $cantidad; ?>">

            <div class="metodo-pago">
                <h2>Método de pago</h2>
                <label><input type="radio" name="metodo" value="credito" required> Tarjeta</label>
                <label><input type="radio" name="metodo" value="efectivo"> Efectivo</label>
            </div>

            <button type="submit" class="boton-negro">Confirmar compra</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>