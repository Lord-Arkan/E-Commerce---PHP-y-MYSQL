<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$mensaje = "";

// Incluir configuraciones y conexiones
include __DIR__ . "/../controllers/config/conexion.php";

if (isset($_POST['btnAccion'])) {
    switch ($_POST['btnAccion']) {
        case 'Agregar':
            if (is_numeric(openssl_decrypt($_POST['id'], COD, KEY))) {
                $ID = openssl_decrypt($_POST['id'], COD, KEY);
            } else {
                $mensaje .= "ID incorrecto<br>";
                break;
            }

            if (is_string(openssl_decrypt($_POST['nombre'], COD, KEY))) {
                $NOMBRE = openssl_decrypt($_POST['nombre'], COD, KEY);
            } else {
                $mensaje .= "Upps... algo pasa con el nombre<br>";
                break;
            }

            if (is_numeric($_POST['cantidad'])) {
                $CANTIDAD = $_POST['cantidad'];
            } else {
                $mensaje .= "Upps... algo pasa con la cantidad<br>";
                break;
            }

            if (is_numeric(openssl_decrypt($_POST['precio'], COD, KEY))) {
                $PRECIO = openssl_decrypt($_POST['precio'], COD, KEY);
            } else {
                $mensaje .= "Upps... algo pasa con el precio<br>";
                break;
            }

            // Obtener el producto desde la base de datos
            $sentencia = $pdo->prepare("SELECT * FROM tbl_productos WHERE id = ?");
            $sentencia->execute([$ID]);
            $producto = $sentencia->fetch(PDO::FETCH_ASSOC);

            // Verificar stock disponible
            if ($producto['cantidad'] < $CANTIDAD) {
                $mensaje .= "Cantidad no disponible. Solo hay " . $producto['cantidad'] . " en stock.<br>";
                break;
            }

            // Construir el producto a agregar al carrito
            $productoCarrito = array(
                'ID' => $ID,
                'NOMBRE' => $producto['nombre'],
                'CANTIDAD' => $CANTIDAD,
                'PRECIO' => $PRECIO,
                'TALLA' => $_POST['talla'],
                'IMAGEN' => $producto['imagen']
            );
            
            // Inicializa el carrito si no existe
            if (!isset($_SESSION['CARRITO'])) {
                $_SESSION['CARRITO'] = array();
            }

            // Verifica si el producto ya está en el carrito
            $idProductos = array_column($_SESSION['CARRITO'], "ID");
            if (in_array($ID, $idProductos)) {
                $mensaje .= "El producto ya ha sido seleccionado<br>";
            } else {
                // Agrega el producto al carrito
                array_push($_SESSION['CARRITO'], $productoCarrito);
                $mensaje .= "Producto agregado al carrito<br>";

                // Actualiza el stock en la base de datos
                $nuevoStock = $producto['cantidad'] - $CANTIDAD;
                $sentencia = $pdo->prepare("UPDATE tbl_productos SET cantidad = ? WHERE id = ?");
                $sentencia->execute([$nuevoStock, $ID]);
            }
            break;

        case "Eliminar":
            if (is_numeric(openssl_decrypt($_POST['id'], COD, KEY))) {
                $ID = openssl_decrypt($_POST['id'], COD, KEY);

                // Buscar el producto en el carrito
                foreach ($_SESSION['CARRITO'] as $indice => $producto) {
                    if ($producto['ID'] == $ID) {
                        // Recuperar la cantidad del producto en el carrito
                        $cantidadCarrito = $producto['CANTIDAD'];

                        // Incrementar stock en la base de datos
                        $sentencia = $pdo->prepare("SELECT cantidad FROM tbl_productos WHERE id = ?");
                        $sentencia->execute([$ID]);
                        $productoBD = $sentencia->fetch(PDO::FETCH_ASSOC);

                        $nuevoStock = $productoBD['cantidad'] + $cantidadCarrito;
                        $sentencia = $pdo->prepare("UPDATE tbl_productos SET cantidad = ? WHERE id = ?");
                        $sentencia->execute([$nuevoStock, $ID]);

                        // Eliminar del carrito
                        unset($_SESSION['CARRITO'][$indice]);
                        $_SESSION['CARRITO'] = array_values($_SESSION['CARRITO']); // Reindexar el array

                        $mensaje .= "Producto eliminado del carrito<br>";
                        break;
                    }
                }
            } else {
                $mensaje .= "ID incorrecto<br>";
            }
            break;
    }
}
?>





