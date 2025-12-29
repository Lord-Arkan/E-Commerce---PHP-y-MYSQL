<?php
session_start(); // Inicia la sesión aquí
include("../../templates/header.php"); // Incluye el header.php
include("../../config/bd.php");

// Funciones y lógica para manejar el formulario de agregar producto
function recibirValor($campo, $default = "") {
    return (isset($_POST[$campo])) ? $_POST[$campo] : $default;
}

function recibirImagen($campo) {
    return (isset($_FILES[$campo]['name'])) ? $_FILES[$campo]['name'] : "";
}

function moverImagen($campo, $nombre_archivo_imagen) {
    $tmp_imagen = $_FILES[$campo]["tmp_name"];
    if ($tmp_imagen != "") {
        move_uploaded_file($tmp_imagen, "../../../Views/assets/img/" . $nombre_archivo_imagen);
    }
}

function insertarRegistro($conexion, $nombre, $descripcion, $nombre_archivo_imagen, $categoria, $enlace, $idusuario) {
    $sentencia = $conexion->prepare("INSERT INTO `tbl_principal` (`nombre`, `descripcion`, `imagen`, `categoria`, `enlace`, `idusuario`) VALUES (:nombre, :descripcion, :imagen, :categoria, :enlace, :idusuario)");
    $sentencia->bindParam(':nombre', $nombre);
    $sentencia->bindParam(':descripcion', $descripcion);
    $sentencia->bindParam(':imagen', $nombre_archivo_imagen);
    $sentencia->bindParam(':categoria', $categoria);
    $sentencia->bindParam(':enlace', $enlace);
    $sentencia->bindParam(':idusuario', $idusuario);
    $sentencia->execute();
}

if ($_POST) {
    $nombre = recibirValor('nombre');
    $descripcion = recibirValor('descripcion');
    $categoria = recibirValor('categoria');
    $imagen = recibirImagen('imagen');
    $enlace = recibirValor('enlace');

    $fecha_imagen = new DateTime();
    $nombre_archivo_imagen = ($imagen != "") ? $fecha_imagen->getTimestamp() . "_" . $imagen : "";

    moverImagen('imagen', $nombre_archivo_imagen);

    // Verifica si 'idusuario' está definido en la sesión
    if (!isset($_SESSION['idusuario'])) {
        die("ID de usuario no está definido en la sesión.");
    }

    $idusuario = $_SESSION['idusuario']; // Obtener ID de usuario de la sesión
    insertarRegistro($conexion, $nombre, $descripcion, $nombre_archivo_imagen, $categoria, $enlace, $idusuario);

    $mensaje = "Registro agregado con éxito.";
    header("Location: index.php?mensaje=" . $mensaje);
    exit; // Asegúrate de que el script se detenga después de redirigir
}
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">Producto</div>
        <div class="card-body">
            <form action="" enctype="multipart/form-data" method="post">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" aria-describedby="helpId" placeholder="Nombre" />
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" aria-describedby="helpId" placeholder="Descripción" />
                </div>
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select class="form-select" name="categoria" id="categoria">
                        <option value="Carrucel">Carrucel</option>
                        <option value="Principal">Principal</option>
                        <option value="Principal2">Principal 2</option>
                        <option value="Noticias">Noticias</option>
                        <option value="Tienda">Tienda</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="imagen" class="form-label">Imagen</label>
                    <input type="file" class="form-control" name="imagen" id="imagen" placeholder="Imagen" aria-describedby="fileHelpId" />
                </div>
                <div class="mb-3">
                    <label for="enlace" class="form-label">Enlace</label>
                    <input type="text" class="form-control" name="enlace" id="enlace" aria-describedby="helpId" placeholder="Enlace" />
                </div>
                <button type="submit" class="btn btn-success">Agregar</button>
                <a name="" id="" class="btn btn-primary" href="index.php" role="button">Cancelar</a>
            </form>
        </div>
        <div class="card-footer text-muted"></div>
    </div>
</div>

<?php include("../../templates/footer.php"); ?>



