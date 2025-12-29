<?php
include __DIR__ . "/../controllers/config/conexion.php";
include __DIR__ . "/carrito.php"; // Asegúrate de que la ruta al archivo carrito.php sea correcta
include __DIR__ . "/Templates/cabecera.php"; // Asegúrate de que la ruta a cabecera.php sea correcta
?>

<br>
<?php
if (!empty($_SESSION['CARRITO'])) {
    ?>
    <div class="container">
        <h3>Lista de Carrito</h3>
        <div class="table-responsive">
            <table class="table table-light table-bordered">
                <thead>
                    <tr>
                        <th scope="col" width="20%" class="text-center">Descripción</th> <!-- Centrar la columna Imagen -->
                        <th scope="col" width="30%" class="text-center">Producto</th>
                        <th scope="col" width="15%" class="text-center">Cantidad</th>
                        <th scope="col" width="15%" class="text-center">Talla</th>
                        <th scope="col" width="20%" class="text-center">Precio</th>
                        <th scope="col" width="15%" class="text-center">Total</th>
                        <th scope="col" width="5%" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0; ?>
                    <?php foreach ($_SESSION['CARRITO'] as $indice => $producto) { ?>
                        <tr>
                            <td class="text-center"><?php echo htmlspecialchars($producto['NOMBRE'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td class="text-center">
                                <img src="assets/img/<?php echo htmlspecialchars($producto['IMAGEN'], ENT_QUOTES, 'UTF-8'); ?>"
                                    class="img-fluid" style="max-width: 75px; height: auto;">
                            </td>
                            <td class="text-center"><?php echo htmlspecialchars($producto['CANTIDAD'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td class="text-center"><?php echo htmlspecialchars($producto['TALLA'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td class="text-center"><?php echo htmlspecialchars($producto['PRECIO'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td class="text-center">
                                <?php echo number_format($producto['PRECIO'] * $producto['CANTIDAD'], 2); ?>
                            </td>
                            <td class="text-center">
                                <form action="" method="post">
                                    <input type="hidden" name="id"
                                        value="<?php echo htmlspecialchars(openssl_encrypt($producto['ID'], COD, KEY), ENT_QUOTES, 'UTF-8'); ?>">
                                    <button class="btn btn-danger" type="submit" name="btnAccion"
                                        value="Eliminar">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php $total += $producto['PRECIO'] * $producto['CANTIDAD']; ?>
                    <?php } ?>
                    <tr>
                        <td colspan="5" class="text-end">
                            <h3>Total</h3>
                        </td>
                        <td class="text-end">
                            <h3>$<?php echo number_format($total, 2); ?></h3>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="7">
                            <form action="pagar.php" method="post">
                                <div class="alert alert-success">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Correo de contacto</label>
                                        <input id="email" name="email" class="form-control" type="email"
                                            placeholder="Por favor escribe tu correo" required>
                                        <div class="form-text">
                                            Los productos se enviarán a este correo
                                        </div>
                                    </div>
                                    <button class="btn btn-primary btn-lg w-100" type="submit" name="btnAccion"
                                        value="proceder">
                                        Proceder a pagar
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

<?php } else { ?>
    <div class="container">
        <div class="alert alert-info text-center">
            No hay productos en el carrito...
        </div>
    </div>
<?php } ?>
<?php include 'Templates/pie.php'; ?>