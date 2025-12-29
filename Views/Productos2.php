<?php include 'Templates/cabecera.php'; ?>
<?php include 'carrito.php'; ?>

<!-- Mostrar mensaje -->
<?php if ($mensaje != "") { ?>
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?php echo $mensaje; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php } ?>

<!-- Carrusel de Imágenes con Controles de Puntos -->
<div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php
        $sentenciaSQL = $pdo->prepare("SELECT imagen, imagen2, imagen3 FROM tbl_productos WHERE categoria = 'promocion'");
        $sentenciaSQL->execute();
        $imagenes = $sentenciaSQL->fetchAll(PDO::FETCH_ASSOC);

        $primero = true;
        foreach ($imagenes as $imagenSet) {
            foreach ($imagenSet as $key => $imagen) {
                if ($imagen != "") {
                    $clase = ($primero) ? 'active' : '';
                    echo '<div class="carousel-item ' . $clase . '">';
                    echo '<img src="assets/img/' . $imagen . '" class="d-block w-100" alt="' . $imagen . '">';
                    echo '</div>';
                    $primero = false;
                }
            }
        }
        ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Siguiente</span>
    </button>
    <div class="carousel-indicators">
        <?php
        $totalSlides = count($imagenes) * 3; // 3 imágenes por producto
        for ($i = 0; $i < $totalSlides; $i++) {
            $clase = ($i === 0) ? 'active' : '';
            echo '<button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="' . $i . '" class="' . $clase . '" aria-label="Slide ' . ($i + 1) . '"></button>';
        }
        ?>
    </div>
</div>

<!-- Mostrar Productos -->
<div class="container mt-5">
    <hr>
    <form method="GET" action="">
        <div class="row">
            <div class="col-md-4">
                <h2>Filtrar por Precio</h2>
                <select name="orden" class="form-select mb-3" aria-label="Filtrar por Precio">
                    <option value="recomendados" selected>Recomendados</option>
                    <option value="menor">Menor Precio</option>
                    <option value="mayor">Mayor Precio</option>
                    <option value="mejor">Mejor Puntuación</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary mt-4">Filtrar</button>
            </div>
        </div>
    </form>
    <hr>
    <div class="col-md-12">
        <h2>Pantalones</h2>
        <hr>
        <div class="row">
            <?php
            $orden = isset($_GET['orden']) ? $_GET['orden'] : 'recomendados';
            $ordenSQL = "";

            switch ($orden) {
                case 'menor':
                    $ordenSQL = "ORDER BY precio ASC";
                    break;
                case 'mayor':
                    $ordenSQL = "ORDER BY precio DESC";
                    break;
                case 'mejor':
                    $ordenSQL = "ORDER BY fecha_agregado DESC";
                    break;
                default:
                    $ordenSQL = "";
            }

            $sentenciaSQL = $pdo->prepare("SELECT * FROM tbl_productos WHERE categoria = 'Pantalon' $ordenSQL");
            $sentenciaSQL->execute();
            $listaPantalones = $sentenciaSQL->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php foreach ($listaPantalones as $pantalon) { ?>
                <div class="col-md-3 col-mobile-6">
                    <div class="card mb-4">
                        <img src="assets/img/<?php echo $pantalon['imagen']; ?>" class="card-img-top"
                            alt="<?php echo $pantalon['nombre']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $pantalon['nombre']; ?></h5>
                            <p class="card-text">$ <?php echo $pantalon['precio']; ?></p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#productModal<?php echo $pantalon['id']; ?>">Comprar</button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="productModal<?php echo $pantalon['id']; ?>" tabindex="-1"
                    aria-labelledby="productModalLabel<?php echo $pantalon['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <h5 class="modal-title" id="productModalLabel<?php echo $pantalon['id']; ?>">
                                    <?php echo $pantalon['nombre']; ?>
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <!-- Carrusel de imágenes -->
                                        <div id="productCarousel<?php echo $pantalon['id']; ?>" class="carousel slide"
                                            data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                <div class="carousel-item active">
                                                    <img src="assets/img/<?php echo $pantalon['imagen']; ?>"
                                                        class="d-block w-100 img-fluid rounded"
                                                        alt="<?php echo $pantalon['nombre']; ?>">
                                                </div>
                                                <div class="carousel-item">
                                                    <img src="assets/img/<?php echo $pantalon['imagen2']; ?>"
                                                        class="d-block w-100 img-fluid rounded"
                                                        alt="<?php echo $pantalon['nombre']; ?>">
                                                </div>
                                                <div class="carousel-item">
                                                    <img src="assets/img/<?php echo $pantalon['imagen3']; ?>"
                                                        class="d-block w-100 img-fluid rounded"
                                                        alt="<?php echo $pantalon['nombre']; ?>">
                                                </div>
                                            </div>
                                            <button class="carousel-control-prev" type="button"
                                                data-bs-target="#productCarousel<?php echo $pantalon['id']; ?>"
                                                data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Anterior</span>
                                            </button>
                                            <button class="carousel-control-next" type="button"
                                                data-bs-target="#productCarousel<?php echo $pantalon['id']; ?>"
                                                data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Siguiente</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h4 class="mb-3"><?php echo $pantalon['nombre']; ?></h4>
                                        <p class="text-muted"><?php echo $pantalon['descripcion']; ?></p>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="text-primary mb-0">$
                                                <?php echo number_format($pantalon['precio'], 2); ?></h5>
                                            <span class="badge bg-success">En stock:
                                                <?php echo $pantalon['cantidad']; ?></span>
                                        </div>
                                        <hr>
                                        <!-- Formulario para agregar al carrito -->
                                        <form action="" method="post">
                                            <input type="hidden" name="id"
                                                value="<?php echo openssl_encrypt($pantalon['id'], COD, KEY); ?>">
                                            <input type="hidden" name="nombre"
                                                value="<?php echo openssl_encrypt($pantalon['nombre'], COD, KEY); ?>">
                                            <input type="hidden" name="precio"
                                                value="<?php echo openssl_encrypt($pantalon['precio'], COD, KEY); ?>">
                                            <input type="hidden" name="btnAccion" value="Agregar">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="cantidad<?php echo $pantalon['id']; ?>" class="form-label">
                                                        <i class="fas fa-shopping-cart"></i> Cantidad:
                                                    </label>
                                                    <input type="number" id="cantidad<?php echo $pantalon['id']; ?>"
                                                        class="form-control" name="cantidad" value="1" min="1"
                                                        max="<?php echo $pantalon['cantidad']; ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="talla<?php echo $pantalon['id']; ?>" class="form-label">
                                                        <i class="fas fa-ruler"></i> Talla:
                                                    </label>
                                                    <select id="talla<?php echo $pantalon['id']; ?>" class="form-select"
                                                        name="talla">
                                                        <option value="S">S</option>
                                                        <option value="M">M</option>
                                                        <option value="L">L</option>
                                                        <option value="XL">XL</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <button class="btn btn-primary btn-lg w-100" type="submit">
                                                <i class="fas fa-cart-plus"></i> Agregar al carrito
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'Templates/pie.php'; ?>