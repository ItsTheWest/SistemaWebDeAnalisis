<x-menu></x-menu>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Estadísticas Producto</title>
    @vite('resources/css/estaprod.css')
    @vite('resources/js/estaproductoindi.js')
    
 
</head>
<x-header></x-header>
<body>
<br>
<div class="contenedor-calendario">
    <label for="fechaInicio">Inicio:</label>
    <input type="date" id="fechaInicio" name="fechaInicio">
    
    <label for="fechaFin">Fin:</label>
    <input type="date" id="fechaFin" name="fechaFin">
    <button class="btn-actualizar">
        <i class="fa-solid fa-sync-alt"></i> Actualizar
    </button>
</div>
<br>
<div class="contenedor-principal">
        <div class="contenedor-izquierdo">
        <img src="/imagesPro3/pro2.jpg" alt="Imagen del Producto">
            <p class="titulo">Caja de manzanas</p>
            <p class="categoria"><strong>Categoría:</strong> Frutas</p>
            <p class="ventas"><strong>Cantidad de Ventas:</strong> 150</p>
            <p class="ganancias"><strong>Cantidad de Ganancia:</strong> $3000</p>
            <p class="precio">Precio: $20.00</p>
            <p class="descripcion">Caja de manzanas frescas, crujientes y dulces, perfectas para disfrutar en cualquier momento. Calidad garantizada en cada mordisco.</p>
        </div>
        <div class="contenedor-derecho">
          <div class="title-container">
            <h2>Evolución de las Ventas de [Producto] </h2>
        </div>
        <hr>
      
        <div class="contenedor-grafico">
        <canvas id="graficoVentas"></canvas>
        </div>
        </div>
    </div>
<br>
<br>

</body>
<x-footer></x-footer>
</html>