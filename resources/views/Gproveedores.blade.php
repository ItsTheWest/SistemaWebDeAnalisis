<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">

    <title>Gestión de Proveedores</title>
    @vite('resources/css/styleCrud.css')
    @vite('resources/css/modalfactorial.css')
    @vite('resources/css/modaleditar.css')
</head>
<body>
<x-menu></x-menu>
<x-header></x-header>

    <div class="main-content">
        <h3 id="titulo">Proveedores</h3>
        <br>
        <a href="/urlaProveedor" class="agregar-button">
        <i class="fa-solid fa-plus"></i>
            Agregar</a>
        <div class="search-bar">
            <form method="GET" action="{{ route('urlCrudProveedor.index') }}" class="search-form">
                <div class="search-container">
                    <button type="submit" class="search-button">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <input type="text" name="search" placeholder="Buscar proveedor..." value="{{ request('search') }}" class="search-input">
                </div>
            </form>
        </div>

        <div class="container">
            <div class="table-container">
                <table id="employeeTable">
                    <thead>
                        <tr>
                            <th>RIF</th>
                            <th>Empresa</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datos as $it)
                        @php
                            $id = $it->idProveedor;
                        @endphp
                        <tr>
                            <td>{{ $it->RIF }}</td>
                            <td>{{ $it->Nombre }}</td>
                            <td>{{ $it->Telefono }}</td>
                            <td>{{ $it->Correo }}</td>
                            <td class="acciones">
                                <div class="botones-container">
                                    <label for="modal-agregar-toggle{{ $it->idProveedor }}" class="combine-button">
                                        <i class="fa-solid fa-plus"></i> Añadir producto
                                    </label>
                                    <input type="checkbox" id="modal-agregar-toggle{{ $it->idProveedor }}" class="modal-checkbox">
                                    <div class="container-modal-agregar" id="modal-agregar-{{ $it->idProveedor }}">
                                        <div class="content-modal-agregar">
                                            <div class="modal-header-agregar">
                                                <h2>Agregar Producto</h2>
                                                <label for="modal-agregar-toggle{{ $it->idProveedor }}" class="close-button-agregar">✖</label>
                                            </div>
                                            <div class="modal-search-bar">
                                                <form method="GET" action="{{ route('urlCrudProveedor.index') }}" class="search-form" onsubmit="event.preventDefault(); realizarBusquedaModal({{ $it->idProveedor }});">
                                                    <input type="text" id="modalSearchInput{{ $it->idProveedor }}" placeholder="Buscar producto " class="search-input">
                                                    <button type="submit" class="search-button">
                                                        <i class="fa-solid fa-magnifying-glass"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            @csrf
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Producto</th>
                                                        <th>Categoria</th>
                                                        <th>Opción</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="modalProductTable{{ $it->idProveedor }}">
                                                    @foreach ($datos1 as $item)
                                                    <tr>
                                                        <form action="{{ url('urlFactorial') }}" method="post" class="formulario-agregar">
                                                            <input type="hidden" name="idProveedor" value="{{ $it->idProveedor }}">
                                                            @csrf
                                                            <td>{{ $item->idProducto }}</td>
                                                            <td>{{ $item->Nombre }}</td>
                                                            <td>{{ $item->categoria->Nombre }}</td>
                                                            <td>
                                                                @if (isset($productosAsociados[$it->idProveedor]) && $productosAsociados[$it->idProveedor]->contains('idProducto', $item->idProducto))
                                                                    <span class="added-label">Añadido</span>
                                                                @else
                                                                    <button placeholder="Agregar" name="idProducto" value="{{ $item->idProducto }}">
                                                                        <i class="fa-solid fa-plus"></i>
                                                                    </button>
                                                                @endif
                                                            </td>
                                                        </form>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <a href="{{ route('proveedor.edit', $it->idProveedor) }}" class="edit-button">
                                        <i class="fa-solid fa-pen"></i> Editar
                                    </a>
                                    <form action="{{ route('proveedores.destroy', $it->idProveedor) }}" method="post" onsubmit="return confirmarEliminacion(event)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-button" value="{{ $it->idProveedor }}">
                                            <i class="fa-solid fa-trash"></i> Eliminar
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
</body>
<br><br>
<x-footer></x-footer>
<script>
    function confirmarEliminacion(event) {
        // Muestra el cuadro de diálogo de confirmación
        const confirmado = confirm('¿Está seguro de que desea eliminar este proveedor?');
        if (!confirmado) {
            // Cancela el envío del formulario si el usuario selecciona "Cancelar"
            event.preventDefault();
        }
        return confirmado;
    }

    document.querySelectorAll('.modal-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                document.body.classList.add('modal-open'); // Desactiva el desplazamiento del fondo
            } else {
                document.body.classList.remove('modal-open'); // Reactiva el desplazamiento del fondo
            }
        });
    });

    // Cerrar modal al hacer clic fuera del contenido
    document.querySelectorAll('.container-modal-agregar').forEach(modal => {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                const checkbox = modal.previousElementSibling; // El checkbox asociado
                if (checkbox && checkbox.type === 'checkbox') {
                    checkbox.checked = false; // Desmarca el checkbox para cerrar el modal
                    document.body.classList.remove('modal-open'); // Reactiva el desplazamiento del fondo
                }
            }
        });
    });

    function realizarBusquedaModal(idProveedor) {
        const input = document.getElementById(`modalSearchInput${idProveedor}`);
        const filter = input.value.toLowerCase();
        const table = document.getElementById(`modalProductTable${idProveedor}`);
        const rows = table.getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            let match = false;

            for (let j = 0; j < cells.length - 1; j++) { // Exclude the last column (buttons)
                if (cells[j] && cells[j].innerText.toLowerCase().includes(filter)) {
                    match = true;
                    break;
                }
            }

            rows[i].style.display = match ? '' : 'none';
        }
    }
</script>
</html>