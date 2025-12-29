<?php
include("templates/header.php");

include("./config/conexion.php");

// Obtener el nombre del usuario logueado
$usuario_logueado = $_SESSION['usuario'];
$sentencia = $pdo->prepare("SELECT nombre FROM tbl_usuarios WHERE usuario = :usuario");
$sentencia->bindParam(':usuario', $usuario_logueado);
$sentencia->execute();
$usuario = $sentencia->fetch(PDO::FETCH_ASSOC);
?>

<br/>
<div class="p-5 mb-4 bg-light rounded-3 mx-auto" style="max-width: 800px;">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?></h1>
        <p class="col-md-8 fs-4">
            ¡Nos alegra verte de nuevo! Aquí puedes gestionar tus productos, consultas y más. Explora las diferentes secciones para administrar tu contenido.
        </p>
        <button class="btn btn-primary btn-lg" type="button" onclick="window.location.href='Sections/principal'">
            Ir a la página principal
        </button>
    </div>
</div>

<?php include("templates/footer.php");?>
