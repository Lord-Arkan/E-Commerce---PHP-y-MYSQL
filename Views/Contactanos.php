<?php
include("../controllers/config/bd.php"); // Asegúrate de que la ruta sea correcta

// Iniciar sesión
session_start();

// Configurar la zona horaria a Perú
date_default_timezone_set('America/Lima');

// Verificar que el formulario haya sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['email']);
    $asunto = trim($_POST['asunto']);
    $mensaje = trim($_POST['mensaje']);

    // Obtener la fecha y hora actual
    $fecha = date('Y-m-d H:i:s');
    // Estado por defecto
    $estado = 'pendiente';

    // Solo ejecutar la consulta si hay datos en los campos
    if (!empty($nombre) && !empty($correo) && !empty($asunto) && !empty($mensaje)) {
        // Preparar la consulta SQL para insertar los datos en la tabla
        $sentenciaSQL = $conexion->prepare("INSERT INTO tbl_consultas (nombre, correo, asunto, mensaje, fecha, estado) VALUES (:nombre, :correo, :asunto, :mensaje, :fecha, :estado)");
        $sentenciaSQL->bindParam(':nombre', $nombre);
        $sentenciaSQL->bindParam(':correo', $correo);
        $sentenciaSQL->bindParam(':asunto', $asunto);
        $sentenciaSQL->bindParam(':mensaje', $mensaje);
        $sentenciaSQL->bindParam(':fecha', $fecha);
        $sentenciaSQL->bindParam(':estado', $estado);

        // Ejecutar la consulta
        if ($sentenciaSQL->execute()) {
            $_SESSION['mensaje_exito'] = "¡Gracias por contactarnos! Su mensaje ha sido enviado exitosamente.";
        } else {
            $_SESSION['mensaje_error'] = "Hubo un error al enviar su mensaje. Por favor, inténtelo de nuevo.";
        }
        
        // Redirigir a la misma página después de enviar el formulario
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $_SESSION['mensaje_error'] = "Todos los campos son obligatorios.";
    }
}

// Mostrar mensajes si existen en la sesión
$mensaje_exito = $_SESSION['mensaje_exito'] ?? null;
$mensaje_error = $_SESSION['mensaje_error'] ?? null;

// Limpiar mensajes después de mostrar
unset($_SESSION['mensaje_exito']);
unset($_SESSION['mensaje_error']);
?>

<?php include 'Templates/cabecera.php'; ?>

<!-- Sección 2 -->
<section class="mt-5">
    <div class="container">
        <div class="row">
            <!-- Mapa de Google -->
            <div class="col-md-6 mb-4">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3939.8952988479355!2d-78.59203868813258!3d-9.073302493650681!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91ab811584edaadb%3A0x23ea7a8331a40336!2sAv%20Jose%20Galvez%20577%2C%20Chimbote%2002803!5e0!3m2!1ses-419!2spe!4v1714457160411!5m2!1ses-419!2spe" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <!-- Formulario de contacto -->
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <h2>Contacta con nosotros</h2>
                </div>
                <?php if ($mensaje_exito): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $mensaje_exito; ?>
                    </div>
                <?php elseif ($mensaje_error): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $mensaje_error; ?>
                    </div>
                <?php endif; ?>
                <form action="" method="post">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese su nombre" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo Electrónico:</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Ingrese su correo electrónico" required>
                    </div>
                    <div class="form-group">
                        <label for="asunto">Asunto:</label>
                        <input type="text" class="form-control" id="asunto" name="asunto" placeholder="Ingrese el asunto del mensaje" required>
                    </div>
                    <div class="form-group">
                        <label for="mensaje">Mensaje:</label>
                        <textarea class="form-control" id="mensaje" name="mensaje" rows="5" style="resize: none;" placeholder="Escriba su mensaje aquí" required></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary mt-3">Enviar Mensaje</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- Fin seccion 2 -->

<!-- Redes Sociales -->
<section class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-left">
                <h2>Síguenos en nuestras redes sociales</h2>
                <div class="social-icons mt-4">
                    <a href="#" class="social-icon">
                        <img src="img/facebook.png" alt="Facebook" style="width: 40px; height: 40px;">
                    </a>
                    <a href="#" class="social-icon">
                        <img src="img/twiter.png" alt="Twitter" style="width: 40px; height: 40px;">
                    </a>
                    <a href="#" class="social-icon">
                        <img src="img/instagram.png" alt="Instagram" style="width: 40px; height: 40px;">
                    </a>
                    <a href="#" class="social-icon">
                        <img src="img/youtube.png" alt="YouTube" style="width: 40px; height: 40px;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Fin Redes Sociales -->

<?php include 'Templates/pie.php'; ?>





