<?php
include ("../../config/bd.php");

if ($_POST) {
    $nombre = $_POST['nombre'] ?? "";
    $usuario = $_POST['usuario'] ?? "";
    $password = $_POST['password'] ?? "";
    $correo = $_POST['correo'] ?? "";
    $acceso = $_POST['acceso'] ?? "";

    $sentencia = $conexion->prepare("INSERT INTO `tbl_usuarios` (`nombre`, `usuario`, `password`, `correo`, `acceso`) VALUES (:nombre, :usuario, :password, :correo, :acceso)");
    $sentencia->bindParam(':nombre', $nombre);
    $sentencia->bindParam(':usuario', $usuario);
    $sentencia->bindParam(':password', $password);
    $sentencia->bindParam(':correo', $correo);
    $sentencia->bindParam(':acceso', $acceso);
    $sentencia->execute();

    header("Location: index.php");
    exit;
}

include ("../../templates/header.php");
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">Agregar Usuario</div>
        <div class="card-body">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Nombre" required />
                </div>
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input type="text" class="form-control" name="usuario" id="usuario" placeholder="Usuario" required />
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Contraseña" required />
                </div>
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="email" class="form-control" name="correo" id="correo" placeholder="Correo" required />
                </div>
                <div class="mb-3">
                    <label for="acceso" class="form-label">Acceso</label>
                    <input type="text" class="form-control" name="acceso" id="acceso" placeholder="Acceso" required />
                </div>
                <button type="submit" class="btn btn-success">Agregar</button>
                <a name="" id="" class="btn btn-primary" href="index.php" role="button">Cancelar</a>
            </form>
        </div>
        <div class="card-footer text-muted"></div>
    </div>
</div>

<?php include ("../../templates/footer.php"); ?>
