<?php
include ("../../config/bd.php");

$id = $_GET['id'] ?? "";

if ($_POST) {
    $nombre = $_POST['nombre'] ?? "";
    $usuario = $_POST['usuario'] ?? "";
    $password = $_POST['password'] ?? "";
    $correo = $_POST['correo'] ?? "";
    $acceso = $_POST['acceso'] ?? "";

    $sentencia = $conexion->prepare("UPDATE `tbl_usuarios` SET `nombre` = :nombre, `usuario` = :usuario, `password` = :password, `correo` = :correo, `acceso` = :acceso WHERE `id` = :id");
    $sentencia->bindParam(':nombre', $nombre);
    $sentencia->bindParam(':usuario', $usuario);
    $sentencia->bindParam(':password', $password);
    $sentencia->bindParam(':correo', $correo);
    $sentencia->bindParam(':acceso', $acceso);
    $sentencia->bindParam(':id', $id);
    $sentencia->execute();

    header("Location: index.php");
    exit;
}

$sentencia = $conexion->prepare("SELECT * FROM `tbl_usuarios` WHERE `id` = :id");
$sentencia->bindParam(':id', $id);
$sentencia->execute();
$usuario = $sentencia->fetch(PDO::FETCH_ASSOC);

include ("../../templates/header.php");
?>

<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-header">Editar Usuario</div>
        <div class="card-body">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required />
                </div>
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input type="text" class="form-control" name="usuario" id="usuario" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" required />
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="password" id="password" value="<?php echo htmlspecialchars($usuario['password']); ?>" required />
                </div>
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="email" class="form-control" name="correo" id="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required />
                </div>
                <div class="mb-3">
                    <label for="acceso" class="form-label">Acceso</label>
                    <input type="text" class="form-control" name="acceso" id="acceso" value="<?php echo htmlspecialchars($usuario['acceso']); ?>" required />
                </div>
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
            </form>
        </div>
        <div class="card-footer text-muted"></div>
    </div>
</div>

<?php include ("../../templates/footer.php"); ?>

