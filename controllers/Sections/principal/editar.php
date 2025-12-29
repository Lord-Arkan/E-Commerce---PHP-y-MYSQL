<?php
include ("../../config/bd.php");

// Verificar si se ha enviado el ID para la edición
$txtID = (isset($_GET['id'])) ? $_GET['id'] : "";

// Función para recibir valores del formulario
function recibirValor($campo, $default = "") {
    return (isset($_POST[$campo])) ? $_POST[$campo] : $default;
}

// Función para mover la imagen subida
function moverImagen($campo, $nombre_archivo_imagen) {
    $tmp_imagen = $_FILES[$campo]["tmp_name"];
    if ($tmp_imagen != "") {
        move_uploaded_file($tmp_imagen, "../../../Views/assets/img/" . $nombre_archivo_imagen);
    }
}

// Función para borrar la imagen anterior
function borrarImagenAnterior($conexion, $txtID) {
    $sentencia = $conexion->prepare("SELECT imagen FROM `tbl_principal` WHERE `id` = :id");
    $sentencia->bindParam(':id', $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

    if (isset($registro["imagen"])) {
        if (file_exists("../../../Views/assets/img/" . $registro["imagen"])) {
            unlink("../../../Views/assets/img/" . $registro["imagen"]);
        }
    }
}

// Función para actualizar el registro
function actualizarRegistro($conexion, $txtID, $nombre, $descripcion, $categoria, $enlace, $nombre_archivo_imagen = "") {
    $sentencia = $conexion->prepare("UPDATE `tbl_principal` SET `nombre` = :nombre, `descripcion` = :descripcion, `categoria` = :categoria, `enlace` = :enlace WHERE `id` = :id");
    $sentencia->bindParam(':nombre', $nombre);
    $sentencia->bindParam(':descripcion', $descripcion);
    $sentencia->bindParam(':categoria', $categoria);
    $sentencia->bindParam(':enlace', $enlace);
    $sentencia->bindParam(':id', $txtID);
    $sentencia->execute();

    if ($nombre_archivo_imagen != "") {
        $sentencia = $conexion->prepare("UPDATE `tbl_principal` SET `imagen` = :imagen WHERE `id` = :id");
        $sentencia->bindParam(':imagen', $nombre_archivo_imagen);
        $sentencia->bindParam(':id', $txtID);
        $sentencia->execute();
    }
}

if ($_POST) {
    $nombre = recibirValor('nombre');
    $descripcion = recibirValor('descripcion');
    $categoria = recibirValor('categoria');
    $enlace = recibirValor('enlace');

    if ($_FILES['imagen']['tmp_name'] != "") {
        $imagen = (isset($_FILES['imagen']['name'])) ? $_FILES['imagen']['name'] : "";
        $fecha_imagen = new DateTime();
        $nombre_archivo_imagen = ($imagen != "") ? $fecha_imagen->getTimestamp() . "_" . $imagen : "";

        moverImagen('imagen', $nombre_archivo_imagen);
        borrarImagenAnterior($conexion, $txtID);
    } else {
        $nombre_archivo_imagen = "";
    }

    actualizarRegistro($conexion, $txtID, $nombre, $descripcion, $categoria, $enlace, $nombre_archivo_imagen);

    $mensaje = "Registro Modificado con éxito.";
    header("Location: index.php?mensaje=" . $mensaje);
}

// Obtener los datos del registro a editar
$sentencia = $conexion->prepare("SELECT * FROM `tbl_principal` WHERE `id` = :id");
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
                    <label for="categoria" class="form-label">Categoría</label>
                    <select class="form-select" name="categoria" id="categoria">
                        <option value="Carrucel" <?php if($registro['categoria'] == 'Carrucel') echo 'selected'; ?>>Carrucel</option>
                        <option value="Principal" <?php if($registro['categoria'] == 'Principal') echo 'selected'; ?>>Principal</option>
                        <option value="Principal2" <?php if($registro['categoria'] == 'Principal2') echo 'selected'; ?>>Principal 2</option>
                        <option value="Noticias" <?php if($registro['categoria'] == 'Noticias') echo 'selected'; ?>>Noticias</option>
                        <option value="Tienda" <?php if($registro['categoria'] == 'Tienda') echo 'selected'; ?>>Tienda</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="enlace" class="form-label">Enlace</label>
                    <input type="text" class="form-control" name="enlace" id="enlace" aria-describedby="helpId" placeholder="Enlace" value="<?php echo $registro['enlace']; ?>" />
                </div>

                <div class="mb-3">
                    <label for="imagen" class="form-label">Imagen Principal</label>
                    <input type="file" class="form-control" name="imagen" id="imagen" placeholder="Imagen Principal" aria-describedby="fileHelpId" />
                    <img width="70" src="../../../Views/assets/img/<?php echo $registro['imagen']; ?>" alt="Imagen actual">
                </div>

                <button type="submit" class="btn btn-success">Guardar Cambios</button>
                <a name="" id="" class="btn btn-primary" href="index.php" role="button">Cancelar</a>

            </form>
        </div>
        <div class="card-footer text-muted"></div>
    </div>
</div>


<?php include ("../../templates/footer.php"); ?>

