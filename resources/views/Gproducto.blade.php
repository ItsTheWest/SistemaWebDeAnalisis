<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <title>Gestión de Productos</title>
 
    @vite('resources/css/styleCrud.css')
    
</head>
<body>
<x-menu></x-menu>
<x-header></x-header>

    <div class="main-content">
        <h3 id="titulo">Productos</h3>
        <br>
        <a href="/urlaproducto" class="agregar-button">
        <i class="fa-solid fa-plus"></i>
            Agregar
        </a>
        <div class="search-bar">
            <form method="GET" action="{{ route('urlCrudProducto.index') }}" class="search-form">
                <div class="search-container">
                    <button type="submit" class="search-button">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <input type="text" name="search" placeholder="Buscar producto..." value="{{ request('search') }}" class="search-input">
                </div>
            </form>
        </div>

 
  

        <div class="container">
            <div class="table-container">
                <table id="employeeTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoria</th>
                            <th>Precio Unitario</th>
                            <th>Stock</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @foreach ($datos as $item )
                            <td>{{$item->idProducto}}</td>
                            <td>{{$item->Nombre}}</td>
                            <td>{{$item->categoria->Nombre}}</td>     
                            <td>{{$item->Precio}}</td>    
                            <td>{{$item->Cantidad}}</td>    
                            <td class="acciones">
                            <div class="botones-container">
                                <a href="{{url('urlCrudProducto/'.$item->idProducto.'/edit') }}" class="edit-button">
                                <i class="fa-solid fa-pen"></i>
                                    Editar
                                </a>
                               
                                <form action="{{ route('productos.destroy', $item->idProducto) }}" method="post" onsubmit="return confirmarEliminacion(event)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-button" value="{{$item->idProducto}}">
                                        <i class="fa-solid fa-trash"></i>  Eliminar
                                    </button>
                                </form>
                                 </div>
                            </td>
                        </tr>
                       
                       @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <x-barra :pagination="$datos->links()"></x-barra>

    <script>
        function confirmarEliminacion(event) {
            // Muestra el cuadro de diálogo de confirmación
            const confirmado = confirm('¿Está seguro de que desea eliminar esta producto?');
            if (!confirmado) {
                // Cancela el envío del formulario si el usuario selecciona "Cancelar"
                event.preventDefault();
            }
            return confirmado;
        }
    </script>
</body>
<br><br>
<x-footer></x-footer>
</html>
