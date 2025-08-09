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

   
    @vite('resources/css/listaproductos.css')
</head>
<x-header></x-header>
<body>
<div class="titulo">
<h1>ESTADÍSTICAS - PRODUCTO</h1>
<p>Descifrando las Tendencias del Mercado Minuto a Minuto</p>
</div>
<div class="container">
<br>
<div class="search-bar">
    <form method="GET" action="{{ route('urlCrudProducto.index') }}">
        <input type="text" name="search" placeholder="Buscar por ID, Nombre, Categoría, Precio o Stock..." value="{{ request('search') }}">
        <input type="hidden" name="view" value="lista">
        
    </form>
</div>

       
      <br>
      <table class="table">
                   
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoria</th>
                            <th>Precio Unitario</th>
                            <th>
                            Opción
                            </th>
                        </tr>
                        <tr>
                            @foreach ($datos as $item )
                            <td>{{$item->idProducto}}</td>
                            <td>{{$item->Nombre}}</td>
                            <td>{{$item->categoria->Nombre}}</td>     
                            <td>{{$item->Precio}}</td>       
                            <td>
                          <a href="/urlestadisticaProducto">
                          <label  class="boton-producto">
                              <i class="fa-solid fa-eye"></i>
                              <p>Ver detalles</p>
                          </label>
                            </a>
                              </td>
                          
                        </tr>
                       @endforeach
                    </table>
                
      
</div>
<x-barra :pagination="$datos->links()"></x-barra>
  <br>

</body>
<x-footer></x-footer>
</html>