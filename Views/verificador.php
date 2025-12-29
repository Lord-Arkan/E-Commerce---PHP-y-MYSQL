<?php
session_start();
include __DIR__ . '/../controllers/config/conexion.php'; // Ensure correct path
include __DIR__ . '/carrito.php'; // Ensure correct path
include __DIR__ . '/Templates/cabecera.php'; // Ensure correct path

// PayPal Configuration
$paypalMode = 'sandbox'; // Change to 'production' when ready
$sandboxClientId = 'Aaq9uflp06xWD-bxpcN1ApYFgklfnbFR9WtfSFR6wLtY4bUIH6XPqK8OVzNgXUqrcB5Jd54_AMOSn4va';
$productionClientId = 'YOUR_PRODUCTION_CLIENT_ID'; // Replace with your production client ID
$paypalClientId = $paypalMode === 'sandbox' ? $sandboxClientId : $productionClientId;
$secret = "EFt3nBHmCErDj9iLSBjZ512tQSZxS6UwMR9RINt2JN1yvgX-UHAsCqJCKig59gGGLUx4Hqv87BBag3Yf";

// Set UTF-8 for the PDO connection
$pdo->exec("SET NAMES utf8");

// Obtain PayPal Access Token
$login = curl_init("https://api.sandbox.paypal.com/v1/oauth2/token");
curl_setopt($login, CURLOPT_RETURNTRANSFER, true);
curl_setopt($login, CURLOPT_USERPWD, $paypalClientId . ":" . $secret);
curl_setopt($login, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
$response = curl_exec($login);
curl_close($login);

$objRespuesta = json_decode($response);
$accessToken = $objRespuesta->access_token;

// Validate if necessary data is in POST
if (isset($_POST['paypalTransactionID']) && isset($_POST['idVenta'])) {
    $paypalTransactionID = $_POST['paypalTransactionID'];
    $idVenta = intval($_POST['idVenta']);

    // Get transaction details from PayPal API
    $consulta = curl_init("https://api.sandbox.paypal.com/v2/checkout/orders/$paypalTransactionID");
    curl_setopt($consulta, CURLOPT_HTTPHEADER, array(
        "Content-Type: application/json",
        "Authorization: Bearer $accessToken"
    )
    );
    curl_setopt($consulta, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($consulta);
    curl_close($consulta);

    $objRespuesta = json_decode($response);

    // Log the response from PayPal
    error_log("Respuesta de PayPal: " . print_r($objRespuesta, true));

    // Verify if the transaction was approved and get relevant data
    if ($objRespuesta && $objRespuesta->status === 'COMPLETED') {
        if ($idVenta) {
            // Convert $objRespuesta to JSON
            $paypalDatos = json_encode($objRespuesta);

            // Verify if the record exists
            $checkSentencia = $pdo->prepare("SELECT ID FROM tbl_ventas WHERE ID = :ID");
            $checkSentencia->bindParam(":ID", $idVenta, PDO::PARAM_INT);
            $checkSentencia->execute();

            if ($checkSentencia->rowCount() > 0) {
                try {
                    $pdo->beginTransaction();

                    // Update the sale in the database
                    $sentencia = $pdo->prepare("UPDATE `tbl_ventas` SET `PaypalDatos` = :PaypalDatos, `status` = 'aprobado' WHERE `ID` = :ID");
                    $sentencia->bindParam(":PaypalDatos", $paypalDatos, PDO::PARAM_STR);
                    $sentencia->bindParam(":ID", $idVenta, PDO::PARAM_INT);
                    $resultado = $sentencia->execute();

                    if (!$resultado) {
                        throw new Exception("Error en la ejecución de la consulta: " . print_r($sentencia->errorInfo(), true));
                    }

                    $pdo->commit();

                    // Get buyer details
                    $payerName = $objRespuesta->payer->name->given_name . " " . $objRespuesta->payer->name->surname;
                    $payerEmail = $objRespuesta->payer->email_address;

                    // Fetch product details
                    $productosSentencia = $pdo->prepare("
                        SELECT p.nombre, d.CANTIDAD, d.PRECIOUNITARIO
                        FROM tbldetalleventa d
                        INNER JOIN tbl_productos p ON d.IDPRODUCTO = p.ID
                        WHERE d.IDVENTA = :IDVENTA
                    ");
                    $productosSentencia->bindParam(":IDVENTA", $idVenta, PDO::PARAM_INT);
                    $productosSentencia->execute();
                    $productos = $productosSentencia->fetchAll(PDO::FETCH_ASSOC);

                    echo '<div class="container mt-5">';
                    echo '<div class="card mx-auto" style="max-width: 900px;">';
                    echo '<div class="card-body">';
                    echo '<h1 class="card-title text-center">Pago Aprobado</h1>';
                    echo '<p class="card-text">El pago se ha completado correctamente.</p>';
                    echo '<hr class="my-4">';
                    echo '<h2>Detalles de la Transacción:</h2>';
                    echo '<p><strong>ID de Transacción PayPal:</strong> ' . $objRespuesta->id . '</p>';
                    echo '<p><strong>Total:</strong> ' . $objRespuesta->purchase_units[0]->amount->value . ' ' . $objRespuesta->purchase_units[0]->amount->currency_code . '</p>';
                    echo '<p><strong>Descripción:</strong> ' . $objRespuesta->purchase_units[0]->description . '</p>';
                    echo '<p><strong>Nombre del comprador:</strong> ' . $payerName . '</p>';
                    echo '<p><strong>Email del comprador:</strong> ' . $payerEmail . '</p>';
                    echo '<hr class="my-4">';
                    echo '<h3>Detalles de los Productos Comprados:</h3>';
                    echo '<table class="table table-bordered">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>Producto</th>';
                    echo '<th>Cantidad</th>';
                    echo '<th>Precio Unitario</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';

                    foreach ($productos as $producto) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($producto['nombre']) . '</td>';
                        echo '<td>' . htmlspecialchars($producto['CANTIDAD']) . '</td>';
                        echo '<td>$' . number_format($producto['PRECIOUNITARIO'], 2) . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody>';
                    echo '</table>';
                    echo '<p>Los detalles de la compra han sido actualizados correctamente en la base de datos.</p>';
                    echo '<a href="fpdf/descargar.php?idVenta=' . $idVenta . '" class="btn btn-primary" target="_blank">Descargar en PDF</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    // Clear cart and end session
                    session_unset();
                    session_destroy();
                } catch (Exception $e) {
                    $pdo->rollBack();
                    echo '<div class="container mt-5">';
                    echo '<div class="alert alert-danger">';
                    echo "Error: " . $e->getMessage();
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="container mt-5">';
                echo '<div class="alert alert-warning">';
                echo "No se encontró el registro con ID: " . $idVenta;
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<div class="container mt-5">';
            echo '<div class="alert alert-danger">';
            echo "Error: No se recibió un ID de venta válido.";
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<div class="container mt-5">';
        echo '<div class="alert alert-danger">';
        echo "Error: La transacción no se completó correctamente.";
        echo '</div>';
        echo '</div>';
    }
} else {
    echo '<div class="container mt-5">';
    echo '<div class="alert alert-danger">';
    echo "Error: Datos insuficientes.";
    echo '</div>';
    echo '</div>';
}
?>

<!-- Include footer -->
<?php include __DIR__ . '/Templates/pie.php'; ?>