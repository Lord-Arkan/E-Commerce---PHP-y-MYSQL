<?php
session_start();
include __DIR__ . '/../../controllers/config/conexion.php'; 

if (isset($_GET['idVenta'])) {
    $idVenta = intval($_GET['idVenta']);

    try {
        $pdo->beginTransaction();

        // Incrementar el campo DESCARGADO para cada producto de la venta
        $sentencia = $pdo->prepare("UPDATE tbldetalleventa SET DESCARGADO = DESCARGADO + 1 WHERE IDVENTA = :IDVENTA");
        $sentencia->bindParam(':IDVENTA', $idVenta, PDO::PARAM_INT);
        $sentencia->execute();

        $pdo->commit();

        // Aquí rediriges a la generación del PDF
        header("Location:PruebaV.php?idVenta=" . $idVenta);
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "No se ha recibido un ID de venta válido.";
}
?>
