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
    <title>Estadísticas</title>
    @vite('resources/css/esta.css')
    @vite('resources/css/barrascat.css')
    @vite('resources/js/barracat.js')
    @vite('resources/css/piecat.css')
    @vite('resources/js/piecat.js')
    @vite('resources/css/lineacat.css')
    @vite('resources/css/imagenes-top5.css')
    @vite('resources/js/lineacat.js')
    @vite('resources/js/car1.js')
    @vite('resources/js/car2.js')
    @vite('resources/js/car3.js')   
    @vite('resources/css/modalsesta.css')
</head>
<x-header></x-header>

<body>

<div class="titulo">
<h1>ESTADÍSTICAS - CATEGORÍAS</h1>
<p>Descifrando las Tendencias del Mercado Minuto a Minuto</p>
<div class="dropdown">
        <button class="dropbtn">Informe
            <span class="triangle"></span>
        </button>
        <div class="dropdown-content">
        <label for="btn-modal" class="boton-modal">
                           
                               <p>Generar Reporte</p>
        </label>
        <label for="btn-modal-historial" class="boton-modal">
                           
                           <p>Historial</p>
    </label>
          
        </div>
    </div>
</div>

<!--Modal de el registro de informe -->
<input type="checkbox" id="btn-modal">
<!-- Contenedor del Modal -->
<div class="container-modal">
    <div class="content-modal">
    <div class="modal-header">
               <p>Generar Reporte</p>
                <label for="btn-modal" class="close-button">✖</label>
    </div>
    <br>
    <form  action="{{url('urlEstadistica')}}" method="post">
      @csrf
    <div class="form-grid">
        <!-- Fila 1: Nombre y Fechas -->
        <div class="form-group">
            <div class="label-container">
            <i class="fa-solid fa-signature"></i>
                <label class="form-label" for="nombre">Nombre del Reporte</label>
            </div>
            <input class="form-input" name="Nombre" type="text" id="nombre" required 
                   placeholder="Ej: Reporte Mensual Ventas">
        </div>

        <div class="form-group">
        <div class="label-container">
        <i class="fa-solid fa-clock"></i>
            <label class="form-label">Fechas</label>
</div>
            <div class="date-group">
                <div class="date-item">
                    <span class="date-label">Desde:</span>
                    <input class="form-input date-input" type="date" id="fecha-inicio" name="fecha" required>
                </div>
                <div class="date-item">
                  
                </div>
            </div>
        </div>

        <!-- Fila 2: Sucursal y Descripción -->
        <div class="form-group">
        <div class="label-container">
        <i class="fa-solid fa-building"></i>
            <label class="form-label" for="sucursal">Sucursal</label>
</div>
            <select class="form-input" id="sucursal" name="idSucursal" required>
                @foreach ($datos as $sucursal)
                <option value="{{$sucursal->idSucursal}}">{{$sucursal->Nombre}}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
        <div class="label-container">
        <i class="fa-solid fa-file-signature"></i>
            <label class="form-label" for="descripcion">Descripción</label>
</div>
            <textarea class="form-input" id="descripcion" rows="4" name="Descripcion"
                      placeholder="Detalles del informe..."></textarea>
        </div>
    </div>
    <div class="subir" >
        
        <button type="submit" class="submit-btn">Generar Reporte</button>
    </div>
</form>

    </div>
    <!-- Cerrar modal haciendo clic fuera -->
    <label for="btn-modal" class="cerrar-modal"></label>
</div>
<!--final del Modal de el registro de informe -->

<!--Modal de el historial de informe -->
<input type="checkbox" id="btn-modal-historial">
<!-- Contenedor del Historial -->
<div class="modal-container-historial">
    <div class="modal-content-historial">
        <div class="modal-historial-header">
            <p>Historial de Reportes</p>
            <label for="btn-modal-historial" class="modal-historial-close-button">✖</label>
</div>
<br>
        <div class="search-bar">
        <input type="text" placeholder="Buscar...">
        <button>
        <i class="fa-solid fa-magnifying-glass"></i>
        </button>
</div>
<br>
        <table class="data-table">
    <thead>
      <tr class="table-header-row">
        <th class="table-header">Nombre de informe</th>
        <th class="table-header">Fecha</th>
        <th class="table-header">Sucursal</th>
        <th class="table-header">Opciones</th>
      </tr>
    </thead>
    <tbody>
      <!-- Fila 1 -->
      @if (!$datos1)
          
     
      @foreach ($datos1 as $item)
      <tr class="table-row">
        <td class="table-data">{{$item->reportes->Nombre}}</td>
        <td class="table-data">{{$item->reportes->fechaCompleta}}</td>
        <td class="table-data">{{$item->Nombre}}</td>
        <td class="table-data">
          <div class="action-container">
            <button class="menu-trigger" tabindex="0"><i class="fa-solid fa-ellipsis-vertical"></i></button>
            <div class="action-menu">
              <a href="/urlReporte" target="_blank" class="menu-item-ver"><i class="fa-solid fa-eye"></i> Vista Previa</a>
              <a href="#" class="menu-item-descargar"><i class="fa-solid fa-download"></i>Descargar</a>
              <a href="#" class="menu-item-eliminar"><i class="fa-solid fa-trash"></i> Eliminar</a>
            </div>
          </div>
        </td>
      </tr>
      @endforeach
       @endif
      <!-- Fila 2 -->
    </tbody>
  </table>

  <br>
    </div>


    <!-- Cerrar historial haciendo clic fuera -->
    <label for="btn-modal-historial" class="modal-historial-cerrar"></label>
</div>  

<!--final del Modal de el historial de informe -->

<div class="dashboard">
    <div class="card">
      <h3>Ventas<br>Total de productos vendidos</h3>
      <div class="value">1896</div>
    </div>
    <div class="card">
      <h3>Ingreso Neto<br><span>Beneficio de las ventas</span></h3>
      <div class="alinear-i">
      <div class="value2">1568 </div>
      <p class="currency-sign">$</p>
     </div>
    </div> 
    <div class="card">
      <h3>% Ganancia / Perdida<br><span>Desempeño Económico </span></h3>
      <div class="value3">46%</div>
    </div>
</div>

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
<div class="contenedor-vertical">
  <div class="container-barracat">  <!--Grafico de barras -->
       
            <!-- Título alineado a la izquierda -->
            <div class="title-container">
            <h2>Demanda Horaria por Categoría a lo Largo del Día</h2>
            </div>
      
    <hr>
        <canvas id="demandChart" ></canvas>
  </div>
  <div class="top-sucursales-container">
  
            <!-- Título alineado a la izquierda -->
            <div class="title-container">
                <h2 > Top de Sucursales con mas Ganancias Diarias</h2>
            </div>
    <hr>
        <div class="sucursales-list">
            <!-- Aquí van las sucursales, ordenadas de mayor a menor ganancia -->
            <div class="sucursal">
                <span class="nombre">Sucursal 1</span>
                <span class="ganancia">$500,000</span>
            </div>
            <div class="sucursal">
                <span class="nombre">Sucursal 2</span>
                <span class="ganancia">$450,000</span>
            </div>
            <div class="sucursal">
                <span class="nombre">Sucursal 3</span>
                <span class="ganancia">$420,000</span>
            </div>
            <div class="sucursal">
              <span class="nombre">Sucursal 4</span>
                <span class="ganancia">$400,000</span>
            </div>
            <div class="sucursal">
                <span class="nombre">Sucursal 5</span>
                <span class="ganancia">$350,000</span>
            </div>
            <div class="sucursal">
                <span class="nombre">Sucursal 6</span>
                <span class="ganancia">$300,000</span>
            </div>
            <div class="sucursal">
                <span class="nombre">Sucursal 7</span>
                <span class="ganancia">$280,000</span>
            </div>
            <div class="sucursal">
                <span class="nombre">Sucursal 8</span>
                <span class="ganancia">$260,000</span>
            </div>
            <!-- Puedes agregar más sucursales -->
        </div>
    </div>
</div>
<div class="contenedor-horizontal">
 <div class="container-pie">
      
            <!-- Título alineado a la izquierda -->
            <div class="title-container">
                <h2>Porcentaje de Demanda Según Categorías</h2>
            </div>

            
    <hr>
    <br>
        <canvas  class="canvas-pie" id="pieChart" ></canvas>

        <!-- Contenedor de barras horizontales -->
         <div class="bars" id="barsContainer"></div>
       </div>
 </div>
</div> 
 <!-- cierra contenedor principal -->

<div class="container-linea">
            <!-- Título alineado a la izquierda -->
            <div class="title-container">
                <h2>Tendencias en la Demanda por Categoría Durante el Tiempo</h2>
            </div>
    <hr>
        <canvas id="myChart" width="400" height="120"></canvas>
</div>

   
    
</body>
<x-footer></x-footer>

</html>
