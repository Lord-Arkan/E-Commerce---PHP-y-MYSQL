<?php
// Cambiar a la ruta absoluta
require_once __DIR__ . '/global.php';

// Construir la cadena de conexión utilizando las constantes
$servidor = "mysql:dbname=" . BD . ";host=" . SERVIDOR;

try {
    // Crear una instancia de PDO para conectar a la base de datos
    $pdo = new PDO(
        $servidor,
        USUARIO,
        PASSWORD,
        array(
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Establecer el modo de error a excepción
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Establecer el modo de fetch por defecto
        )
    );

} catch (PDOException $e) {

    error_log("Error de conexión: " . $e->getMessage());

}
?>

