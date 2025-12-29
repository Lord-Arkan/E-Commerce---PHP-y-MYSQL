<?php
include ("../../config/bd.php");

// Obtener el ID del registro a eliminar si está presente
$txtID = (isset($_GET['id'])) ? $_GET['id'] : "";
// SELECCIONAR REGISTROS
$sentencia = $conexion->prepare("SELECT * FROM `tbl_usuarios`");
$sentencia->execute();
$lista_usuarios = $sentencia->fetchAll(PDO::FETCH_ASSOC);

// Función para eliminar un registro
if (isset($_GET['eliminar_id'])) {
    $eliminar_id = $_GET['eliminar_id'];
    
    // Eliminar el registro de la base de datos
    $sentencia_eliminar = $conexion->prepare("DELETE FROM `tbl_usuarios` WHERE `id` = :id");
    $sentencia_eliminar->bindParam(':id', $eliminar_id);
    $sentencia_eliminar->execute();

    // Redireccionar después de eliminar
    header("Location: index.php");
    exit;
}

include ("../../templates/header.php"); ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-primary" href="crear.php" role="button">Agregar Usuario</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-primary">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Correo</th>
                            <th scope="col">Contraseña</th>
                            <th scope="col">Acceso</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_usuarios as $usuario): ?>
                            <tr>
                                <td><?php echo $usuario['ID']; ?></td>
                                <td><?php echo $usuario['nombre']; ?></td>
                                <td><?php echo $usuario['usuario']; ?></td>
                                <td><?php echo $usuario['correo']; ?></td>
                                <td><?php echo $usuario['password']; ?></td>
                                <td><?php echo $usuario['acceso']; ?></td>
                                <td>
                                    <a name="" id="" href="editar.php?id=<?php echo $usuario['ID']; ?>" class="btn btn-warning">Editar</a>
                                    <a name="" id="" href="index.php?eliminar_id=<?php echo $usuario['ID']; ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include ("../../templates/footer.php"); ?>

