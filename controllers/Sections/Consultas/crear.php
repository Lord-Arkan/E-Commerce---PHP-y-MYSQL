<?php
session_start();
include("../../config/bd.php");

// Verifica si el usuario está autenticado
if (!isset($_SESSION['idusuario'])) {
    die("Acceso denegado. Inicie sesión para continuar.");
}

// Eliminar consulta
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sentencia = $conexion->prepare("DELETE FROM `tbl_consultas` WHERE `id` = :id");
    $sentencia->bindParam(':id', $id);
    $sentencia->execute();
    header("Location: " . $_SERVER['PHP_SELF']); // Redirige para evitar reenvío del formulario
}

// Atender consulta
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consulta_id = $_POST['consulta_id'];
    $correo = $_POST['correo'];
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];
    $usuario_id = $_SESSION['idusuario']; // ID del usuario que está respondiendo

    // Actualiza el estado de la consulta a "atendido"
    $sentencia = $conexion->prepare("UPDATE `tbl_consultas` SET `estado` = 'atendido', `idusuario` = :idusuario WHERE `id` = :id");
    $sentencia->bindParam(':id', $consulta_id);
    $sentencia->bindParam(':idusuario', $usuario_id);
    $sentencia->execute();

    // Simulación de envío de correo
    // Puedes usar mail() o una biblioteca de correo para enviar el mensaje
    // mail($correo, $asunto, $mensaje);

    // Redirige al usuario con un mensaje
    echo "<script>alert('Mensaje enviado'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
    exit;
}

// Obtener datos de consultas
$sentencia = $conexion->prepare("SELECT * FROM `tbl_consultas`");
$sentencia->execute();
$consultas = $sentencia->fetchAll(PDO::FETCH_ASSOC);

include("../../templates/header.php");
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">Consultas Registradas</div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Asunto</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($consultas as $consulta) : ?>
                        <tr>
                            <td><?php echo $consulta['id']; ?></td>
                            <td><?php echo $consulta['nombre']; ?></td>
                            <td><?php echo $consulta['correo']; ?></td>
                            <td><?php echo $consulta['asunto']; ?></td>
                            <td><?php echo $consulta['mensaje']; ?></td>
                            <td><?php echo $consulta['fecha']; ?></td>
                            <td><?php echo $consulta['estado']; ?></td>
                            <td>
                                <a href="?delete_id=<?php echo $consulta['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este registro?');">Eliminar</a>
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#attendModal<?php echo $consulta['id']; ?>">Atender</button>
                            </td>
                        </tr>

                        <!-- Modal para atender consulta -->
                        <div class="modal fade" id="attendModal<?php echo $consulta['id']; ?>" tabindex="-1" aria-labelledby="attendModalLabel<?php echo $consulta['id']; ?>" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="attendModalLabel<?php echo $consulta['id']; ?>">Responder Consulta</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="" method="post">
                                            <input type="hidden" name="consulta_id" value="<?php echo $consulta['id']; ?>">
                                            <div class="mb-3">
                                                <label for="recipientEmail<?php echo $consulta['id']; ?>" class="form-label">Correo</label>
                                                <input type="email" class="form-control" id="recipientEmail<?php echo $consulta['id']; ?>" name="correo" value="<?php echo $consulta['correo']; ?>" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label for="responseSubject<?php echo $consulta['id']; ?>" class="form-label">Asunto</label>
                                                <input type="text" class="form-control" id="responseSubject<?php echo $consulta['id']; ?>" name="asunto" placeholder="Escribe el asunto de tu respuesta" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="responseMessage<?php echo $consulta['id']; ?>" class="form-label">Mensaje</label>
                                                <textarea class="form-control" id="responseMessage<?php echo $consulta['id']; ?>" name="mensaje" rows="6" placeholder="Escribe tu respuesta aquí..." required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Enviar Respuesta</button>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer text-muted"></div>
    </div>
</div>

<?php include("../../templates/footer.php"); ?>
