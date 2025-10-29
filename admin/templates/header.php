<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: ../index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Administrador - Visual Arts</title>
        <link rel="stylesheet" href="./css/bootstrap.min.css">
        <link rel="stylesheet" href="./css/style.css">
        <link rel="shortcut icon" href="./css/icons/logo.png" type="image/x-icon">
        
    </head>
    <body>
        <header>
            <nav class="navbar navbar-expand-sm navbar-dark bg-dark mb-3">
                <div class="container">
                    <img src="./css/icons/logo.png" alt="" style="width: 70px; height: 70px; margin-right: 10px;">
                    <a class="navbar-brand" href="inicio.php"><strong>Visual Arts</strong></a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="inicio.php" aria-current="page">Inicio<span class="visually-hidden">(current)</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="./ver_productos.php">Productos</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="./ver_ventas.php">Ventas</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="./salir.php">Salir</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <main>
            <section class="container">

