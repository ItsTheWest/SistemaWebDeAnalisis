    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styles.css">
        
        <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">

        @vite('resources/css/styleCrud.css')
    
        <title>Gestión de Empleados</title>
    </head>
    <body>
    <x-menu></x-menu>
    <x-header></x-header>

        <div class="page-container">
    
            <!-- Menú Lateral -->
            <!-- Contenido Principal -->
            <div class="main-content">
                <h3 id="titulo">Empleados</h3>
                <br>
                <a href="/urlaEmpleado" class="agregar-button">
                <i class="fa-solid fa-plus"></i>
                    Agregar
                </a>
                <div class="search-bar">
                    <form method="GET" action="{{ route('urlCrudEmpleado.index') }}" class="search-form">
                        <div class="search-container">
                            <button type="submit" class="search-button">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                            <input type="text" name="search" placeholder="Buscar empleado..." value="{{ request('search') }}" class="search-input">
                        </div>
                    </form>
                </div>
                <!-- Contenedor de la Tabla -->
                <div class="container">
                    <div class="table-container">
                        <table id="employeeTable">
                            <thead>
                                <tr>
                                    <th>CI</th>
                                    <th>Nombre</th>
                                    <th>Correo Electrónico</th>
                                    <th>Teléfono</th>
                                    <th>Sucursal</th>
                                    <th>Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>
                                @foreach ($datos as $item )
                                <td>{{$item->CI}}</td>
                                <td>{{$item->Nombre}}</td>
                                <td>{{$item->Correo}}</td>     
                                <td>{{$item->Telefono}}</td>    
                                <td>{{$item->sucursales->Nombre}}</td>    
                            
                                    
                                    <td class="acciones">
                                <div class="botones-container">
                                <a href="{{ route('empleado.edit', $item->idEmpleado) }}" class="edit-button">
                                    <i class="fa-solid fa-pen"></i> Editar
                                </a>
                                    <form action="{{ route('empleado.destroy', $item->idEmpleado) }}" method="post" onsubmit="return confirmarEliminacion(event)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-button" value="{{$item->idEmpleaod}}">
                                            <i class="fa-solid fa-trash"></i> Eliminar
                                        </button>
                                    </form>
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
                const confirmado = confirm('¿Está seguro de que desea eliminar esta empleado?');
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

