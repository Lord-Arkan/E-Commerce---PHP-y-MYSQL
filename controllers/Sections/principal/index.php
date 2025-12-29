<?php
include ("../../config/bd.php");

// Función para obtener el nombre de la imagen asociada a un registro
function obtenerNombreImagen($conexion, $id) {
    $sentencia = $conexion->prepare("SELECT `imagen` FROM `tbl_principal` WHERE `id` = :id");
    $sentencia->bindParam(':id', $id);
    $sentencia->execute();
    return $sentencia->fetch(PDO::FETCH_ASSOC)['imagen'];
}

// Función para eliminar un registro de la base de datos
function eliminarRegistro($conexion, $id) {
    $sentencia = $conexion->prepare("DELETE FROM `tbl_principal` WHERE `id` = :id");
    $sentencia->bindParam(':id', $id);
    $sentencia->execute();
}

// Función para eliminar el archivo de imagen asociado a un registro
function eliminarImagen($nombre_imagen) {
    if (!empty($nombre_imagen)) {
        $ruta_imagen = "../../../Views/assets/img/" . $nombre_imagen;
        if (file_exists($ruta_imagen)) {
            unlink($ruta_imagen);
        }
    }
}

$txtID = (isset($_GET['id'])) ? $_GET['id'] : "";

// SELECCIONAR REGISTROS
$sentencia = $conexion->prepare("
    SELECT p.*, u.nombre AS usuario_nombre
    FROM `tbl_principal` p
    LEFT JOIN `tbl_usuarios` u ON p.idusuario = u.ID
");
$sentencia->execute();
$lista_productos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['eliminar_id'])) {
    $eliminar_id = $_GET['eliminar_id'];
    
    $nombre_imagen = obtenerNombreImagen($conexion, $eliminar_id);
    eliminarRegistro($conexion, $eliminar_id);
    eliminarImagen($nombre_imagen);

    header("Location: index.php");
    exit;
}

include ("../../templates/header.php");
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-primary" href="crear.php" role="button">Agregar Registros</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Imagen</th>
                            <th scope="col">Enlace</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_productos as $registro): ?>
                            <tr>
                                <td><?php echo $registro['id']; ?></td>
                                <td><?php echo $registro['nombre']; ?></td>
                                <td><?php echo $registro['descripcion']; ?></td>
                                <td><img width="70" src="../../../Views/assets/img/<?php echo $registro['imagen']; ?>"></td>
                                <td><?php echo $registro['enlace']; ?></td>
                                <td><?php echo $registro['categoria']; ?></td>
                                <td><?php echo $registro['usuario_nombre']; ?></td>
                                <td>
                                    <a name="" id="" href="editar.php?id=<?php echo $registro['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                    <a name="" id="" href="index.php?eliminar_id=<?php echo $registro['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este registro?')">Eliminar</a>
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

