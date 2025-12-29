<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Love Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Navegador -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Love Boutique</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarNav">
                <ul class="navbar-nav ms-auto me-3">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownProductos" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Productos
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownProductos">
                            <li><a class="dropdown-item" href="Productos1.php">Blusas</a></li>
                            <li><a class="dropdown-item" href="Productos2.php">Pantalones</a></li>
                            <li><a class="dropdown-item" href="Productos3.php">Vestidos</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="novedades.php">Novedades</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownNosotros" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Nosotros
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownNosotros">
                            <li><a class="dropdown-item" href="Nosotros.php">Nuestra historia</a></li>
                            <li><a class="dropdown-item" href="Contactanos.php">Contactanos</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex" action="#" method="get">
                    <input class="form-control me-2" type="search" name="q" placeholder="Buscar" aria-label="Search">
                    <button class="btn btn-outline-light btn-search" type="submit"></button>
                </form>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="mostrarCarrito.php">
                            <img src="img/carrito2.png" alt="Carrito" class="img-fluid" style="width: 24px; height: 24px;">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Offcanvas Navbar -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Love Boutique</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form class="d-flex mb-3">
                <input class="form-control me-2" type="search" placeholder="Buscar" aria-label="Search">
                <button class="btn btn-outline-dark btn-search" type="submit"></button>
            </form>
            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Inicio</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownProductos" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Productos
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownProductos">
                        <li><a class="dropdown-item" href="Productos1.php">Blusas</a></li>
                        <li><a class="dropdown-item" href="Productos2.php">Pantalones</a></li>
                        <li><a class="dropdown-item" href="Productos3.php">Vestidos</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="novedades.php">Novedades</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownNosotros" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Nosotros
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownNosotros">
                        <li><a class="dropdown-item" href="Nosotros.php">Nuestra historia</a></li>
                        <li><a class="dropdown-item" href="Contactanos.php">Contactanos</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="mostrarCarrito.php">
                        <img src="img/carrito.png" alt="Carrito" class="img-fluid" style="width: 24px; height: 24px;">
                    </a>
                </li>
            </ul>
        </div>
    </div>













