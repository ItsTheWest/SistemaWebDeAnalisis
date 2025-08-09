<x-header></x-header>
<x-menu></x-menu>
<br><br><br><br>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="Informe.css"> </head>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 
  @vite('resources/css/reporte.css')
  @vite('resources/js/reportebarras.js')
  @vite('resources/js/reportecurvas.js')
  <title>Reporte</title>
  
  
</head>

<body>
<div class="container">
    <div class="header-logo">
        <img src="/images/logoV.png"alt="Logo Industrias Ariova">
        <div class="text-container">
            <span class="company-name">Supermecados El Valle</span>
            <span class="company-slogan">"Innovación y calidad en cada producto"</span>
        </div>
    </div>
    <hr>
    <br>
    <table class="tabla-información">
        <thead>
            <tr>
                <th>DATOS GENERALES</th>
                
            </tr>
        </thead>
        <tbody>
           <tr class="bold">
           
           <td>AUTOR</td>
                <td>SUCURSAL</td>
                <td>FECHA</td>

</tr>
            <tr>
                <td>Patricia Juárez</td>
                <td>Marketing</td>
                <td>08-12 de julio de 2019</td>
            </tr>
        </tbody>
    </table>
    <div class="grid-metricas">
        <div class="cuadro-metrica">
            <div class="valor-metrica">100</div>
            <div class="etiqueta-metrica">Ventas</div>
        </div>
        
        <div class="cuadro-metrica">
            <div class="valor-metrica">1000 Bs</div>
            <div class="etiqueta-metrica">Ingreso Neto</div>
        </div>
        <div class="cuadro-metrica">
            <div class="valor-metrica ">200 Bs</div>
            <div class="etiqueta-metrica">Ganancias totales</div>
        </div>
        <div class="cuadro-metrica">
            <div class="valor-metrica ">1.8%</div>
            <div class="etiqueta-metrica">Rentabilidad</div>
        </div>
    </div>
    <br>
    <div class="encabezados">
    <div class="encabezado-left">PRODUCTO DESTACADO</div>
    <div class="encabezado-right">PRODUCTOS CON MAYOR DEMANDA </div>
</div>

   
<div class="contenedor-estadistica">
    <div class="box" id="left-box">
        <img src="/imagesPro3/pro2.jpg" alt="Chocolate Suizo" class="product-img">
        <div class="product-name">Manzanas</div>
        <div class="info">Ganancia: <strong>$5000</strong></div>
        <div class="info">Ventas: <strong>150 unidades</strong></div>
        <div class="price">Precio: $10</div>
        <p lcass="por">Porcentaje de Contribución en Ventas</p>
        <div class="progress-container">
            <span>75%</span>
            <div class="progress-bar-container">
                <div class="progress-bar" style="width: 75%;"></div>
            </div>
            <span>100%</span>
        </div>
 
    
    </div>
    <div class="box">
      
        <div class="chart-container">
            <canvas id="barChart"></canvas>
        </div>
    </div>
</div>
<br>
<div class="encabezados">
<div class="encabezado-right">VARIACIÓN EN LA DEMANDA DE LAS CATEGORÍAS MÁS VENDIDAS</div>
    <div class="encabezado-left">PRODUCTOS MENOS SOLICITADOS</div>
  
</div>
<div class="contenedor-estadistica">

    <div class="box">
    <div class="chart-container-curva">
        <canvas id="demandaChartcurva"></canvas>
    </div>
       
    </div>
    <div class="box" id="left-box">
    <div class="product-section">
            <div class="product-title"> Manzanas</div>
            <div class="bar-wrapper">
                <div class="sales-info">40 ventas</div>
                <div class="progress-background">
                    <div class="progress-fill" style="width: 40%;">40%</div>
                </div>
                <div class="sales-info">60 stock</div>
            </div>
        </div>
        <div class="product-section">
            <div class="product-title"> Manzanas</div>
            <div class="bar-wrapper">
                <div class="sales-info">40 ventas</div>
                <div class="progress-background">
                    <div class="progress-fill" style="width: 40%;">40%</div>
                </div>
                <div class="sales-info">60 stock</div>
            </div>
        </div>

        <div class="product-section">
            <div class="product-title"> Plátanos</div>
            <div class="bar-wrapper">
                <div class="sales-info">20 ventas</div>
                <div class="progress-background">
                    <div class="progress-fill" style="width: 20%;">20%</div>
                </div>
                <div class="sales-info">80 stock</div>
            </div>
        </div>

        <div class="product-section">
            <div class="product-title"> Naranjas</div>
            <div class="bar-wrapper">
                <div class="sales-info">60 ventas</div>
                <div class="progress-background">
                    <div class="progress-fill" style="width: 60%;">60%</div>
                </div>
                <div class="sales-info">40 stock</div>
            </div>
        </div>
      
   </div>
  
</div>

</div>
<br>
<div class="contenedor-botones">
    <button class="boton actualizar">
    <i class="fa-solid fa-download"></i>Descargar
    </button>
  <a href="/urlEstadistica" class="link-btn">
    <button class="boton atras">
      <i class="fas fa-arrow-left"></i> Atrás
    </button>
  </div>
  <a>

</body>
<script src="reportebarras.js"></script>
<br>
<x-footer></x-footer>
</html>
