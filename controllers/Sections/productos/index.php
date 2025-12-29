<?php
include ("../../config/bd.php");

$txtID = (isset($_GET['id'])) ? $_GET['id'] : "";

// SELECCIONAR REGISTROS
$sentencia = $conexion->prepare("SELECT p.*, u.nombre AS usuario_nombre
                                 FROM `tbl_productos` p
                                 JOIN `tbl_usuarios` u ON p.idusuario = u.ID");
$sentencia->execute();
$lista_productos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

// Función para eliminar un registro
if (isset($_GET['eliminar_id'])) {
    $eliminar_id = $_GET['eliminar_id'];
    
    // Obtener el nombre del archivo de imagen asociado al registro
    $sentencia_nombre_imagen = $conexion->prepare("SELECT `imagen`, `imagen2`, `imagen3` FROM `tbl_productos` WHERE `id` = :id");
    $sentencia_nombre_imagen->bindParam(':id', $eliminar_id);
    $sentencia_nombre_imagen->execute();
    $nombre_imagenes = $sentencia_nombre_imagen->fetch(PDO::FETCH_ASSOC);

    // Eliminar el registro de la base de datos
    $sentencia_eliminar = $conexion->prepare("DELETE FROM `tbl_productos` WHERE `id` = :id");
    $sentencia_eliminar->bindParam(':id', $eliminar_id);
    $sentencia_eliminar->execute();
    
    // Eliminar los archivos de imagen asociados si existen
    foreach ($nombre_imagenes as $nombre_imagen) {
        if (!empty($nombre_imagen)) {
            $ruta_imagen = "../../../Views/assets/img/" . $nombre_imagen;
            if (file_exists($ruta_imagen)) {
                unlink($ruta_imagen);
            }
        }
    }

    // Redireccionar después de eliminar
    header("Location: index.php");
    exit;
}

include ("../../templates/header.php"); ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-primary" href="crear.php" role="button">Agregar Registros</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-primary">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Imagen 1</th>
                            <th scope="col">Imagen 2</th>
                            <th scope="col">Imagen 3</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Cantidad</th>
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
                                <td><img width="70" src="../../../Views/assets/img/<?php echo $registro['imagen']; ?>"></td>
                                <td><img width="70" src="../../../Views/assets/img/<?php echo $registro['imagen2']; ?>"></td>
                                <td><img width="70" src="../../../Views/assets/img/<?php echo $registro['imagen3']; ?>"></td>
                                <td><?php echo $registro['descripcion']; ?></td>
                                <td><?php echo $registro['precio']; ?></td>
                                <td><?php echo $registro['cantidad']; ?></td>
                                <td><?php echo $registro['categoria']; ?></td>
                                <td><?php echo $registro['usuario_nombre']; ?></td>
                                <td>
                                    <a name="" id="" href="editar.php?id=<?php echo $registro['id']; ?>" class="btn btn-warning">Editar</a>
                                    <a name="" id="" href="index.php?eliminar_id=<?php echo $registro['id']; ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este registro?')">Eliminar</a>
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






