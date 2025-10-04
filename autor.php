<?php
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
<link rel="stylesheet" href="css/estilos_bienvenida.css">
<link rel="stylesheet" href="css/estilo_ordenar.css">
<link rel="stylesheet" href="css/estilo_autor.css">
<!-- script confetti -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<!-- fin script confetti -->

<style>
    .centrar{
    text-align: center;
    color: black;
}

.derechos{
    font-size: 12px;
    color: black;
}

.imagen{
    max-width: 10%;
    height: auto;
}

.contenedor{
    box-shadow: 10px 15px; color: rgba(0, 0, 0, 0.21);
        width: 900px;
    background: white;
    margin: 0 auto;
    padding: 30px;
    padding-left: 50px;
    padding-right: 50px;
    margin-top: 150px;
    border-radius: 10px;
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    background-color: rgba(63, 145, 192, 1);

}

.texto{
    color: black;
}

.body{
    background-image: url(https://images.vexels.com/media/users/3/193495/raw/671324239ff3a7abc23b77e5345a82b7-diseno-de-fondo-de-coronavirus-bloodstream.jpg);
    background-size: 2000px;
}

.btn {
    padding: 10px 16px;
    background: #0a89a0ff;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
}
</style>

<title>Autores</title>
</head>

    <body class="body">

<div class="contenedor">
    <p>
        <img class="imagen" src="https://liceosanfrancisco.cl/imagen_liceo/liceo_footer.png" alt="">
    </p>
<H1 class="centrar">Derechos de Autor</H1>
<table  class="table table-bordered">
    <tr>
        <td class="centrar">Francisco Cerda</td>
        <td class="centrar">Joaquin Galvez</td>
        <td class="centrar">Hector Morales</td>
    </tr>

    <tr>
        <td class="centrar">Mathias Villalobos</td>
        <td class="centrar">Alonso Villarroel</td>
        <td class="centrar">Curso: 4C</td>
    </tr>
</table>
<table>
    <tr>
        <td class="derechos">©2025 Liceosanfrancisco</td>
    </tr>
</table>

<p class="centrar">
<a class="btn" href="index.html">Volver al menu</a>
</p>
</body>
</html>
