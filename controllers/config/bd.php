<?php

$servidor = "localhost";
$baseDeDatos = "tienda";
$usuario = "root";
$contrasenia = "seguridad10";

try {
    $opciones = array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Habilitar excepciones de errores
        PDO::ATTR_EMULATE_PREPARES => false, // Desactivar emulación de preparación
    );

    $conexion = new PDO("mysql:host=$servidor;dbname=$baseDeDatos", $usuario, $contrasenia, $opciones);
} catch (PDOException $error) {
    echo "Error de conexión: " . $error->getMessage();
}
?>
