<?php
session_start();
include ("../../config/bd.php");

function recepcionar_valores($post, $files, $key) {
    return (isset($post[$key])) ? $post[$key] : ((isset($files[$key]['name'])) ? $files[$key]['name'] : "");
}

function mover_imagenes($imagen, $tmp_imagen, $timestamp, $suffix) {
    if ($tmp_imagen != "") {
        $nombre_archivo_imagen = $timestamp . $suffix . "_" . $imagen;
        move_uploaded_file($tmp_imagen, "../../../Views/assets/img/" . $nombre_archivo_imagen);
        return $nombre_archivo_imagen;
    }
    return "";
}

function insertar_producto($conexion, $nombre, $descripcion, $precio, $cantidad, $categoria, $imagen, $imagen2, $imagen3, $idusuario) {
    $sentencia = $conexion->prepare("INSERT INTO `tbl_productos` (`nombre`, `descripcion`, `precio`, `cantidad`, `categoria`, `imagen`, `imagen2`, `imagen3`, `idusuario`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $sentencia->execute([$nombre, $descripcion, $precio, $cantidad, $categoria, $imagen, $imagen2, $imagen3, $idusuario]);
}

if ($_POST) {
    $nombre = recepcionar_valores($_POST, $_FILES, 'nombre');
    $descripcion = recepcionar_valores($_POST, $_FILES, 'descripcion');
    $precio = recepcionar_valores($_POST, $_FILES, 'precio');
    $cantidad = recepcionar_valores($_POST, $_FILES, 'cantidad');
    $categoria = recepcionar_valores($_POST, $_FILES, 'categoria');
    $imagen = recepcionar_valores($_POST, $_FILES, 'imagen');
    $imagen2 = recepcionar_valores($_POST, $_FILES, 'imagen2');
    $imagen3 = recepcionar_valores($_POST, $_FILES, 'imagen3');

    $fecha_imagen = new DateTime();
    $timestamp = $fecha_imagen->getTimestamp();

    $nombre_archivo_imagen = mover_imagenes($imagen, $_FILES["imagen"]["tmp_name"], $timestamp, "_1");
    $nombre_archivo_imagen2 = mover_imagenes($imagen2, $_FILES["imagen2"]["tmp_name"], $timestamp, "_2");
    $nombre_archivo_imagen3 = mover_imagenes($imagen3, $_FILES["imagen3"]["tmp_name"], $timestamp, "_3");

    // Verifica si 'idusuario' está definido en la sesión
    if (!isset($_SESSION['idusuario'])) {
        die("ID de usuario no está definido en la sesión.");
    }

    $idusuario = $_SESSION['idusuario']; // Obtener ID de usuario de la sesión

    insertar_producto($conexion, $nombre, $descripcion, $precio, $cantidad, $categoria, $nombre_archivo_imagen, $nombre_archivo_imagen2, $nombre_archivo_imagen3, $idusuario);
    
    $mensaje = "Registro agregado con éxito.";
    header("Location: index.php?mensaje=".$mensaje);
    exit;
}

include ("../../templates/header.php");
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">Producto</div>
        <div class="card-body">
            <form action="" enctype="multipart/form-data" method="post">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" aria-describedby="helpId" placeholder="Nombre" required />
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" aria-describedby="helpId" placeholder="Descripción" required />
                </div>
                <div class="mb-3">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="text" class="form-control" name="precio" id="precio" aria-describedby="helpId" placeholder="Precio" required />
                </div>
                <div class="mb-3">
                    <label for="cantidad" class="form-label">Cantidad</label>
                    <input type="number" class="form-control" name="cantidad" id="cantidad" aria-describedby="helpId" placeholder="Cantidad" required />
                </div>
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select class="form-select" name="categoria" id="categoria" required>
                        <option value="">Seleccionar</option>
                        <option value="Blusa">Blusa</option>
                        <option value="Pantalon">Pantalones</option>
                        <option value="Vestido">Vestidos</option>
                        <option value="promocion">Promoción</option>
                        <option value="Novedades1">Novedades 1</option>
                        <option value="Novedades2">Novedades 2</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="imagen" class="form-label">Imagen Principal</label>
                    <input type="file" class="form-control" name="imagen" id="imagen" placeholder="Imagen Principal" aria-describedby="fileHelpId" required />
                </div>
                <div class="mb-3">
                    <label for="imagen2" class="form-label">Imagen 2</label>
                    <input type="file" class="form-control" name="imagen2" id="imagen2" placeholder="Imagen 2" aria-describedby="fileHelpId" required />
                </div>
                <div class="mb-3">
                    <label for="imagen3" class="form-label">Imagen 3</label>
                    <input type="file" class="form-control" name="imagen3" id="imagen3" placeholder="Imagen 3" aria-describedby="fileHelpId" required />
                </div>
                <button type="submit" class="btn btn-success">Agregar</button>
                <a name="" id="" class="btn btn-primary" href="index.php" role="button">Cancelar</a>
            </form>
        </div>
        <div class="card-footer text-muted"></div>
    </div>
</div>

<?php include ("../../templates/footer.php"); ?>






