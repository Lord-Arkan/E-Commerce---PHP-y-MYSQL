<?php include 'Templates/cabecera.php'; ?>
<!--Carousel -->
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php
        include ("../controllers/config/bd.php");

        // Obtener las imágenes de la tabla tbl_principal con la categoría "Carrucel"
        $sentenciaSQL = $conexion->prepare("SELECT imagen FROM tbl_principal WHERE categoria = 'Carrucel'");
        $sentenciaSQL->execute();
        $imagenes = $sentenciaSQL->fetchAll(PDO::FETCH_COLUMN);

        // Iterar sobre las imágenes y generar los elementos del carrusel
        $primero = true;
        foreach ($imagenes as $imagen) {
            $clase = ($primero) ? 'active' : '';
            echo '<div class="carousel-item ' . $clase . '">';
            echo '<img src="assets/img/' . $imagen . '" class="d-block w-100" alt="' . $imagen . '">';
            echo '</div>';
            $primero = false;
        }

        ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
        data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
        data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
<!--Carousel -->

<?php
include ("../controllers/config/bd.php");

// Obtener el primer elemento de la tabla tbl_usuarios con la categoría "Principal"
$sentenciaSQL1 = $conexion->prepare("SELECT * FROM tbl_principal WHERE categoria= 'Principal' ");
$sentenciaSQL1->execute();
$principal1 = $sentenciaSQL1->fetch(PDO::FETCH_ASSOC);

// Obtener todos los elementos de la tabla tbl_usuarios con la categoría "Principal 2"
$sentenciaSQL2 = $conexion->prepare("SELECT * FROM tbl_principal WHERE categoria = 'Principal2'");
$sentenciaSQL2->execute();
$principal2 = $sentenciaSQL2->fetchAll(PDO::FETCH_ASSOC);
?>

<!--Principal -->
<div class="container mt-5">
    <div class="row">
        <!-- Categoria Principal 1 -->
        <?php if ($principal1): ?>
            <div class="col-md-6">
                <div class="card mb-4">
                    <img src="assets/img/<?php echo htmlspecialchars($principal1['imagen']); ?>" class="card-img-top"
                        alt="<?php echo htmlspecialchars($principal1['nombre']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($principal1['nombre']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($principal1['descripcion']); ?></p>
                        <a href="<?php echo htmlspecialchars($principal1['enlace']); ?>"
                            class="btn btn-primary stretched-link">Ver detalles</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Categoria Principal 2 -->
        <div class="col-md-6">
            <div class="row">
                <?php foreach ($principal2 as $elemento): ?>
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <img src="assets/img/<?php echo htmlspecialchars($elemento['imagen']); ?>"
                                class="card-img-top" alt="<?php echo htmlspecialchars($elemento['nombre']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($elemento['nombre']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($elemento['descripcion']); ?></p>
                                <a href="<?php echo htmlspecialchars($elemento['enlace']); ?>"
                                    class="btn btn-primary stretched-link">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<!--Principal -->
<?php
include ("../controllers/config/bd.php");

$sentenciaSQL = $conexion->prepare("SELECT * FROM tbl_principal WHERE categoria = 'Noticias' LIMIT 3");
$sentenciaSQL->execute();
$noticias = $sentenciaSQL->fetchAll(PDO::FETCH_ASSOC);
?>

<!--Noticias-->
<section class="mt-5">
    <div class="container">
        <h2 class="text-center mb-4">Noticias</h2>
        <div class="row">
            <?php foreach ($noticias as $noticia): ?>
                <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="assets/img/<?php echo htmlspecialchars($noticia['imagen']); ?>" class="card-img-top"
                            alt="<?php echo htmlspecialchars($noticia['nombre']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($noticia['nombre']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($noticia['descripcion']); ?></p>
                            <a href="<?php echo htmlspecialchars($noticia['enlace']); ?>"
                                class="btn btn-primary stretched-link">Leer más</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!--Fin noticias-->

<!-- Redes Sociales -->
<section class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-left">
                <h2>Síguenos en nuestras redes sociales</h2>
                <div class="social-icons mt-4">
                    <a href="#" class="social-icon">
                        <img src="img/facebook.png" alt="Facebook" style="width: 40px; height: 40px;">
                    </a>
                    <a href="#" class="social-icon">
                        <img src="img/twiter.png" alt="Twitter" style="width: 40px; height: 40px;">
                    </a>
                    <a href="#" class="social-icon">
                        <img src="img/instagram.png" alt="Instagram" style="width: 40px; height: 40px;">
                    </a>
                    <a href="#" class="social-icon">
                        <img src="img/youtube.png" alt="YouTube" style="width: 40px; height: 40px;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Fin Redes Sociales -->
<?php include 'Templates/pie.php'; ?>