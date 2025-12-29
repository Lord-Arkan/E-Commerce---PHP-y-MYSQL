<?php
// Verifica que la sesión esté iniciada y que el usuario esté autenticado
@session_start(); 
$url_base = "http://localhost/love-boutique/controllers/";
if (!isset($_SESSION['usuario'])) {
    header("Location: " . $url_base . "login.php");
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Administrador</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-1dZ2L7oMo2SkcrF0L/Sb6X4ofTOMg4IgTLMZ/QQlTT6Kl/MZyEjkLnDiYaM0IJN0TOUvKwQG6Oo7L7nJk5x6FA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <script type="text/javascript" charset="utf-8" src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">Administrador</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $url_base; ?>Sections/principal"><i class="fas fa-home"></i> Principal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $url_base; ?>Sections/productos"><i class="fas fa-box"></i> Productos</a>
                </li>
                <?php if ($_SESSION['acceso'] === 'administrador') { ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $url_base; ?>Sections/Usuarios"><i class="fas fa-users"></i> Usuarios</a>
                </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $url_base; ?>Sections/Consultas/crear.php"><i class="fas fa-envelope"></i> Consultas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $url_base; ?>cerrar.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
                </li>
            </ul>
        </div>
    </nav>
</header>
<main class="container mt-4">
    <script>
        <?php if (isset($_GET['mensaje'])) { ?>
        Swal.fire({ icon: "success", title: "<?php echo $_GET['mensaje']; ?>" })
        <?php } ?>
    </script>
</main>



