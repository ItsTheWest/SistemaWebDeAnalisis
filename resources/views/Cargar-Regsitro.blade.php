<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga/Registro</title>
    <!-- Enlace a Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  
    @vite(['resources/sass/app.scss', 'resources/css/Carga-Style.css'])
</head>
<body>
<x-menu></x-menu>
<x-header></x-header>
<div class="titulo">
<h1>VENTAS - CARGA / REGISTRO</h1>
<p>Transformando Oportunidades en Ventas</p>
<a href="/urlRegistro">
    <button class="top-right-button">Registrar Venta Individual</button>
</a>
<br>
</div>
    <div class="container">
        <h1>CARGA DE VENTAS</h1>
        <p class="car">Seleccione un archivo en el formato de Excel para realizar un carga masiva de ventas</p>
        <div class="buttons">
            <div class="file-input-wrapper">
                <button class="main-button">Subir un archivo Excel</button>
                <input type="file" class="file-input" accept=".xlsx, .xls">
            </div>
            <div class="icon-buttons">
                <button class="icon-button"><i class="fa-solid fa-upload"></i></button>
                <button class="icon-button"><i class="fa-solid fa-xmark"></i></button>
            </div>
        </div>
        <p class="drag-text">Recuerde que el archivo debe de estar en el formato adecuado</p>
    </div>
</body>



<x-footer></x-footer>
</html>