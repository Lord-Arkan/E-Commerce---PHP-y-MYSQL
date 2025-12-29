<?php include 'Templates/cabecera.php'; ?>

<!--Principal-->
<main class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4">Bienvenidos a Love Boutique</h2>
            <p>Somos una tienda de ropa femenina que ofrece una amplia selección de prendas de moda para mujeres de todas las edades y estilos. En Love Boutique, nos apasiona ayudar a nuestras clientas a expresar su personalidad a través de la moda, ofreciendo productos de calidad y últimas tendencias a precios accesibles.</p>
            <p>Nuestro compromiso es brindar una experiencia de compra única y satisfactoria, donde cada cliente se sienta especial y valorado. Ya sea que estés buscando el conjunto perfecto para una ocasión especial o simplemente quieras renovar tu armario, en Love Boutique encontrarás todo lo que necesitas.</p>
        </div>


        <div class="col-md-4">
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            include("../controllers/config/bd.php"); // Asegúrate de que esta ruta sea correcta

            // Obtener las imágenes de la tabla tbl_principal con la categoría "Tienda"
            $sentenciaSQL = $conexion->prepare("SELECT imagen FROM tbl_principal WHERE categoria = 'Tienda'");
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
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
</div>


    
</main>
<!--fin Principal-->

<!--Sección Misión y Visión-->
<section class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <h2>Nuestra Misión</h2>
            <p>Nuestra misión en Love Boutique es proporcionar a nuestras clientas una experiencia de compra excepcional, ofreciendo productos de moda de alta calidad que reflejen su estilo y personalidad. Nos esforzamos por ser una fuente confiable de inspiración y tendencias, brindando un servicio al cliente excepcional en un ambiente acogedor y amigable.</p>
        </div>
        <div class="col-md-6">
            <h2>Nuestra Visión</h2>
            <p>En Love Boutique, aspiramos a ser reconocidos como líderes en moda femenina, estableciendo estándares de excelencia en calidad, estilo y servicio al cliente. Buscamos expandir nuestra presencia y continuar creciendo como una marca de confianza que inspire a las mujeres a expresarse a través de la moda en todo el mundo.</p>
        </div>
    </div>
</section>
<!--Fin Sección Misión y Visión-->

<!--Sección Suscripción-->
<section class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h2 class="text-center">Suscríbete para recibir nuestras últimas novedades</h2>
            <p class="text-center">¡No te pierdas nuestras promociones exclusivas, lanzamientos de productos y más! Suscríbete a nuestro boletín para recibir actualizaciones directamente en tu bandeja de entrada.</p>
            <form class="text-center">
                <div class="input-group mb-3">
                    <input type="email" class="form-control" placeholder="Tu correo electrónico" aria-label="Tu correo electrónico" aria-describedby="button-addon2">
                    <button class="btn btn-primary" type="button" id="button-addon2">Suscribirse</button>
                </div>
            </form>
        </div>
    </div>
</section>
<!--Fin Sección Suscripción-->

<!--Sección Envíos-->
<section class="container mt-5">
    <div class="row">
        <div class="col">
            <h2 class="text-center">Envíos a todo el Perú y más allá</h2>
            <p class="text-center">En Love Boutique, estamos comprometidos a llevar la moda a donde quiera que estés. Realizamos envíos a todo el territorio peruano y también ofrecemos envíos internacionales para que puedas disfrutar de nuestras prendas exclusivas sin importar tu ubicación. ¡Haz tu pedido hoy y recíbelo en la puerta de tu casa!</p>
        </div>
    </div>
</section>
<!--Fin Sección Envíos-->

<?php include 'Templates/pie.php'; ?>


