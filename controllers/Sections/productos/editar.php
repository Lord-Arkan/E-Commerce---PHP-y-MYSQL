<?php
include ("../../config/bd.php");

function recepcionar_valores($post, $files, $key) {
    return (isset($post[$key])) ? $post[$key] : ((isset($files[$key]['name'])) ? $files[$key]['name'] : "");
}

function actualizar_producto($conexion, $id, $nombre, $descripcion, $precio, $cantidad, $categoria) {
    $sentencia = $conexion->prepare("UPDATE `tbl_productos` SET `nombre` = :nombre, `descripcion` = :descripcion, `precio` = :precio, `cantidad` = :cantidad, `categoria` = :categoria WHERE `id` = :id");
    $sentencia->bindParam(':nombre', $nombre);
    $sentencia->bindParam(':descripcion', $descripcion);
    $sentencia->bindParam(':precio', $precio);
    $sentencia->bindParam(':cantidad', $cantidad);
    $sentencia->bindParam(':categoria', $categoria);
    $sentencia->bindParam(':id', $id);
    $sentencia->execute();
}

function actualizar_imagen($conexion, $id, $file, $tmp_file, $suffix) {
    if ($tmp_file != "") {
        $fecha_imagen = new DateTime();
        $nombre_archivo_imagen = $fecha_imagen->getTimestamp() . "_" . $file;
        move_uploaded_file($tmp_file, "../../../Views/assets/img/" . $nombre_archivo_imagen);

        $sentencia = $conexion->prepare("SELECT `imagen$suffix` FROM `tbl_productos` WHERE `id` = :id");
        $sentencia->bindParam(':id', $id);
        $sentencia->execute();
        $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

        if (isset($registro["imagen$suffix"])) {
            if (file_exists("../../../Views/assets/img/" . $registro["imagen$suffix"])) {
                unlink("../../../Views/assets/img/" . $registro["imagen$suffix"]);
            }
        }

        $sentencia = $conexion->prepare("UPDATE `tbl_productos` SET `imagen$suffix` = :imagen WHERE `id` = :id");
        $sentencia->bindParam(':imagen', $nombre_archivo_imagen);
        $sentencia->bindParam(':id', $id);
        $sentencia->execute();

        return $nombre_archivo_imagen;
    }
    return "";
}

$txtID = (isset($_GET['id'])) ? $_GET['id'] : "";

if ($_POST) {
    $nombre = recepcionar_valores($_POST, $_FILES, 'nombre');
    $descripcion = recepcionar_valores($_POST, $_FILES, 'descripcion');
    $precio = recepcionar_valores($_POST, $_FILES, 'precio');
    $cantidad = recepcionar_valores($_POST, $_FILES, 'cantidad');
    $categoria = recepcionar_valores($_POST, $_FILES, 'categoria');

    actualizar_producto($conexion, $txtID, $nombre, $descripcion, $precio, $cantidad, $categoria);

    for ($i = 1; $i <= 3; $i++) {
        actualizar_imagen($conexion, $txtID, $_FILES["imagen$i"]['name'], $_FILES["imagen$i"]['tmp_name'], $i);
    }

    $mensaje = "Registro Modificado con éxito.";
    header("Location: index.php?mensaje=".$mensaje);
}

$sentencia = $conexion->prepare("SELECT * FROM `tbl_productos` WHERE `id` = :id");
$sentencia->bindParam(':id', $txtID);
$sentencia->execute();
$registro = $sentencia->fetch(PDO::FETCH_ASSOC);

include ("../../templates/header.php");
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">Editar Producto</div>
        <div class="card-body">
            <form action="" enctype="multipart/form-data" method="post">
                <input type="hidden" name="id" id="id" value="<?php echo $txtID; ?>" />
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" aria-describedby="helpId" placeholder="Nombre" value="<?php echo $registro['nombre']; ?>" />
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" aria-describedby="helpId" placeholder="Descripción" value="<?php echo $registro['descripcion']; ?>" />
                </div>
                <div class="mb-3">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="text" class="form-control" name="precio" id="precio" aria-describedby="helpId" placeholder="Precio" value="<?php echo $registro['precio']; ?>" />
                </div>
                <div class="mb-3">
                    <label for="cantidad" class="form-label">Cantidad</label>
                    <input type="number" class="form-control" name="cantidad" id="cantidad" aria-describedby="helpId" placeholder="Cantidad" value="<?php echo $registro['cantidad']; ?>" />
                </div>
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select class="form-select" name="categoria" id="categoria">
                        <option value="Blusa" <?php if($registro['categoria'] == 'Blusa') echo 'selected'; ?>>Blusa</option>
                        <option value="Pantalon" <?php if($registro['categoria'] == 'Pantalon') echo 'selected'; ?>>Pantalones</option>
                        <option value="Vestido" <?php if($registro['categoria'] == 'Vestido') echo 'selected'; ?>>Vestidos</option>
                        <option value="Novedades1" <?php if($registro['categoria'] == 'Novedades1') echo 'selected'; ?>>Novedades 1</option>
                        <option value="Novedades2" <?php if($registro['categoria'] == 'Novedades2') echo 'selected'; ?>>Novedades 2</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="imagen" class="form-label">Imagen Principal</label>
                    <input type="file" class="form-control" name="imagen" id="imagen" placeholder="Imagen Principal" aria-describedby="fileHelpId" />
                    <img width="70" src="../../../Views/assets/img/<?php echo $registro['imagen']; ?>" width="100" alt="Imagen actual">
                </div>
                <div class="mb-3">
                    <label for="imagen2" class="form-label">Imagen 2</label>
                    <input type="file" class="form-control" name="imagen2" id="imagen2" placeholder="Imagen 2" aria-describedby="fileHelpId" />
                    <img width="70" src="../../../Views/assets/img/<?php echo $registro['imagen2']; ?>" width="100" alt="Imagen actual">
                </div>
                <div class="mb-3">
                    <label for="imagen3" class="form-label">Imagen 3</label>
                    <input type="file" class="form-control" name="imagen3" id="imagen3" placeholder="Imagen 3" aria-describedby="fileHelpId" />
                    <img width="70" src="../../../Views/assets/img/<?php echo $registro['imagen3']; ?>" width="100" alt="Imagen actual">
                </div>
                <button type="submit" class="btn btn-success">Guardar Cambios</button>
                <a name="" id="" class="btn btn-primary" href="index.php" role="button">Cancelar</a>
            </form>
        </div>
    </div>
</div>


<?php include ("../../templates/footer.php"); ?>





