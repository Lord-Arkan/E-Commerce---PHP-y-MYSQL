<?php
session_start();
include __DIR__ . "/../controllers/config/conexion.php"; // Ensure correct path
include __DIR__ . "/carrito.php"; // Ensure correct path
include __DIR__ . "/Templates/cabecera.php"; // Ensure correct path

// Modo de PayPal: 'sandbox' o 'production'
$paypalMode = 'sandbox'; // Cambia a 'production' cuando estés listo para producción

// IDs de cliente para sandbox y producción
$sandboxClientId = 'Aaq9uflp06xWD-bxpcN1ApYFgklfnbFR9WtfSFR6wLtY4bUIH6XPqK8OVzNgXUqrcB5Jd54_AMOSn4va';
$productionClientId = 'YOUR_PRODUCTION_CLIENT_ID'; // Reemplaza con tu client ID de producción

// Selección del ID de cliente basado en el modo
$paypalClientId = $paypalMode === 'sandbox' ? $sandboxClientId : $productionClientId;

$total = 0;
$idVenta = 0;
if ($_POST) {
    $SID = session_id();
    $correo = $_POST['email'];

    foreach ($_SESSION['CARRITO'] as $indice => $producto) {
        $total += $producto['PRECIO'] * $producto['CANTIDAD'];
    }

    $sentencia = $pdo->prepare("INSERT INTO `tbl_ventas` (`ID`, `ClaveTransanccion`, `PaypalDatos`, `Fecha`, `Correo`, `Total`, `status`) VALUES (NULL, :ClaveTransanccion, '', NOW(), :correo, :total, 'pendiente')");
    $sentencia->bindParam(':ClaveTransanccion', $SID);
    $sentencia->bindParam(':correo', $correo);
    $sentencia->bindParam(':total', $total);

    $sentencia->execute();
    $idVenta = $pdo->lastInsertId();

    foreach ($_SESSION['CARRITO'] as $indice => $producto) {
        $sentencia = $pdo->prepare("INSERT INTO `tbldetalleventa` (`ID`, `IDVENTA`, `IDPRODUCTO`, `PRECIOUNITARIO`, `CANTIDAD`, `DESCARGADO`) VALUES (NULL, :IDVENTA, :IDPRODUCTO, :PRECIOUNITARIO, :CANTIDAD, '0');");

        $sentencia->bindParam(':IDVENTA', $idVenta);
        $sentencia->bindParam(':IDPRODUCTO', $producto['ID']);
        $sentencia->bindParam(':PRECIOUNITARIO', $producto['PRECIO']);
        $sentencia->bindParam(':CANTIDAD', $producto['CANTIDAD']);

        $sentencia->execute();
    }
}
?>
<br><br><br>
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo $paypalClientId; ?>&currency=USD"></script>

<div class="container mt-5 mb-5">
    <div class="jumbotron jumbotron-fluid text-center bg-light shadow-sm p-4 rounded">
        <div class="container">
            <h1 class="display-4 font-weight-bold">¡Paso Final!</h1>
            <hr class="my-4">
            <p class="lead">Estás a punto de pagar con PayPal la cantidad de:</p>
            <h2 class="font-weight-bold text-primary">$<?php echo number_format($total, 2); ?></h2>
            <div id="paypal-button-container" class="mt-4"></div>
            <p class="mt-4">Los detalles de su compra se enviaran directamete a su correo<br>
            <strong>(Para aclaraciones: franklinlopezb1993@gmail.com)</strong></p>
        </div>
    </div>
</div>

<style>
    .jumbotron {
        margin-top: 40px;
        margin-bottom: 40px;
        padding: 2rem;
    }
    #paypal-button-container {
        display: inline-block;
        margin-top: 20px;
    }
</style>

<script>
    var total = '<?php echo $total; ?>';
    var description = 'Compra de productos a Love Boutique por un total de: $' + total;
    var custom = '<?php echo $idVenta; ?>'; // ID de venta sin codificar

    paypal.Buttons({
        style: {
            layout: 'horizontal',
            color: 'gold',
            shape: 'rect',
            label: 'pay',
            height: 40,
            branding: true
        },
        createOrder: function (data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: total
                    },
                    description: description,
                    custom_id: custom,
                    invoice_id: 'INVOICE-' + custom
                }]
            });
        },
        onApprove: function (data, actions) {
            return actions.order.capture().then(function (details) {
                alert('Transacción completada por ' + details.payer.name.given_name);
                alert('Pago completado. ID de transacción: ' + details.id);

                let formData = new FormData();
                formData.append("idVenta", custom);
                formData.append("paypalTransactionID", details.id);

                fetch("verificador.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    document.body.innerHTML = result;
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            });
        }
    }).render('#paypal-button-container');
</script>
<br><br><br><br>
<?php include __DIR__ . "/Templates/pie.php"; ?>
