<?php
require ('./fpdf.php');
include __DIR__ . '/../../controllers/config/conexion.php'; // Ensure correct path

class PDF extends FPDF
{
    public $numeroboleta;

    // Cabecera de página
    function Header()
    {
        // Número de Boleta (izquierda)
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(0, 0, 0);
        $this->SetXY(10, 10);
        $this->Cell(50, 6, utf8_decode('N° Boleta:'), 0, 1, 'L');
        $this->SetXY(10, 16);
        $this->SetFont('Arial', '', 12);
        $this->Cell(50, 6, $this->numeroboleta, 0, 1, 'L');

        // Logo (derecha)
        $this->Image('../img/icono.jpeg', $this->GetPageWidth() - 30, 10, 20);
        
        // Título
        $this->SetFont('Arial', 'B', 19);
        $this->SetTextColor(0, 0, 0);
        $this->SetXY(10, 30);
        $this->Cell(0, 15, utf8_decode('Love Boutique'), 0, 1, 'C');
        $this->Ln(3);
        $this->SetTextColor(0, 0, 0);
        
        // Datos alineados a la izquierda
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(30, 10, utf8_decode("Ubicación:"), 0, 0, 'L', 0);
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 10, utf8_decode("Av. Jose Gálvez 205 Las Flores"), 0, 1, 'L', 0);
        
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(30, 10, utf8_decode("Teléfono:"), 0, 0, 'L', 0);
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 10, utf8_decode("987563214"), 0, 1, 'L', 0);
        
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(30, 10, utf8_decode("Correo:"), 0, 0, 'L', 0);
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 10, utf8_decode("loveboutique@gmail.com"), 0, 1, 'L', 0);
        
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(30, 10, utf8_decode("Sucursal:"), 0, 0, 'L', 0);
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 10, utf8_decode("Chimbote"), 0, 1, 'L', 0);
        
        $this->Ln(10);
        
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', 'BU', 15);
        $this->Cell(0, 10, utf8_decode("REPORTE DE COMPRA"), 0, 1, 'C', 0);
        $this->Ln(7);
    }


    // Pie de página
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');

        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $hoy = date('d/m/Y');
        $this->Cell(0, 10, utf8_decode($hoy), 0, 0, 'R');
    }
}

if (isset($_GET['idVenta'])) {
    $idVenta = intval($_GET['idVenta']);

    $pdf = new PDF();
    $pdf->numeroboleta = mt_rand(100000000, 999999999);  // Genera un número aleatorio de 9 dígitos
    $pdf->AddPage();
    $pdf->AliasNbPages();

    $pdf->SetFont('Arial', '', 12);
    $pdf->SetDrawColor(163, 163, 163);

    // Fetch sale details and product details
    $ventaSentencia = $pdo->prepare("
        SELECT v.Fecha, v.PaypalDatos, d.IDVENTA
        FROM tbl_ventas v
        INNER JOIN tbldetalleventa d ON v.ID = d.IDVENTA
        WHERE v.ID = :IDVENTA
    ");
    $ventaSentencia->bindParam(":IDVENTA", $idVenta, PDO::PARAM_INT);
    $ventaSentencia->execute();
    $venta = $ventaSentencia->fetch(PDO::FETCH_ASSOC);

    // Decode JSON
    $paypalDatos = json_decode($venta['PaypalDatos'], true);

    // Extract name and email
    $payerName = isset($paypalDatos['payer']['name']['given_name']) ? $paypalDatos['payer']['name']['given_name'] . " " . $paypalDatos['payer']['name']['surname'] : 'N/A';
    $payerEmail = isset($paypalDatos['payer']['email_address']) ? $paypalDatos['payer']['email_address'] : 'N/A';

    // Display information in the PDF
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(60, 10, utf8_decode("Fecha de la Compra:"), 0, 0, 'L');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, utf8_decode(date('d/m/Y', strtotime($venta['Fecha']))), 0, 1, 'L');

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(60, 10, utf8_decode("Nombre del Comprador:"), 0, 0, 'L');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, utf8_decode($payerName), 0, 1, 'L');

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(60, 10, utf8_decode("Email del Comprador:"), 0, 0, 'L');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, utf8_decode($payerEmail), 0, 1, 'L');

    $pdf->Ln(10);

    // Agregar encabezados de la tabla
    $pdf->SetFillColor(28, 40, 51); // Nuevo color de fondo: azul oscuro
    $pdf->SetTextColor(255, 255, 255); // Color de texto: blanco
    $pdf->SetDrawColor(163, 163, 163); // Color del borde
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(18, 10, utf8_decode('N°'), 1, 0, 'C', 1);
    $pdf->Cell(50, 10, utf8_decode('PRODUCTO'), 1, 0, 'C', 1);
    $pdf->Cell(30, 10, utf8_decode('PRECIO'), 1, 0, 'C', 1);
    $pdf->Cell(25, 10, utf8_decode('CANTIDAD'), 1, 0, 'C', 1);
    $pdf->Cell(50, 10, utf8_decode('TOTAL'), 1, 1, 'C', 1);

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

    $totalGlobal = 0;
    $pdf->SetFont('Arial', '', 11);
    $pdf->SetTextColor(0, 0, 0); // Reset text color to black

    foreach ($productos as $index => $producto) {
        $total = $producto['CANTIDAD'] * $producto['PRECIOUNITARIO'];
        $totalGlobal += $total;
        $pdf->Cell(18, 10, utf8_decode($index + 1), 1, 0, 'C', 0);
        $pdf->Cell(50, 10, utf8_decode($producto["nombre"]), 1, 0, 'C', 0);
        $pdf->Cell(30, 10, utf8_decode(number_format($producto["PRECIOUNITARIO"], 2)), 1, 0, 'C', 0);
        $pdf->Cell(25, 10, utf8_decode($producto["CANTIDAD"]), 1, 0, 'C', 0);
        $pdf->Cell(50, 10, utf8_decode(number_format($total, 2)), 1, 1, 'C', 0);
    }

    // Agregar total global
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetFillColor(28, 40, 51); // Mismo color azul oscuro para la fila del total
    $pdf->SetTextColor(255, 255, 255); // Color de texto blanco para el total
    $pdf->Cell(123, 10, utf8_decode('Total de compra'), 1, 0, 'C', 1);
    $pdf->SetTextColor(0, 0, 0); // Volver al color negro para el monto total
    $pdf->Cell(50, 10, utf8_decode('$' . number_format($totalGlobal, 2)), 1, 1, 'C', 0);

    // Output PDF
    $pdf->Output('ReporteCompra.pdf', 'I');
} else {
    echo "No se ha proporcionado un ID de venta válido.";
}
?>