<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    
    @vite('resources/css/styleCrud.css')
    @vite('resources/css/modalañadir.css')
    
    <title>Gestión de Categorías</title>
</head>
<body>
<x-menu></x-menu>
<x-header></x-header>

<div class="page-container">
    <!-- Menú Lateral -->
    <!-- Contenido Principal -->
    <div class="main-content">
        <h3 id="titulo">Categorías</h3>
        <br>
        <label for="modal-agregar-toggle" class="agregar-button">
            <i class="fa-solid fa-plus"></i> Agregar
        </label>
        <div class="search-bar">
            <form method="GET" action="{{ route('urlCrudCategoria.index') }}" class="search-form">
                <div class="search-container">
                    <button type="submit" class="search-button">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <input type="text" name="search" placeholder="Buscar categoría..." value="{{ request('search') }}" class="search-input">
                </div>
            </form>
        </div>

        <!-- Contenedor de la Tabla -->
        <div class="container">
            <div class="table-container">
                <table id="categoryTable">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datos as $categoria)
                        <tr>
                            <td>{{ $categoria->Nombre }}</td>
                            <td>{{ $categoria->Descripcion }}</td>
                            <td class="acciones">
                                <div class="botones-container">
                                    <button class="edit-button" onclick="openEditModal({{ $categoria->idCategoria }})">
                                        <i class="fa-solid fa-pen"></i> Editar
                                    </button>
                                    <form action="{{ route('categoria.destroy', $categoria->idCategoria) }}" method="post" onsubmit="return confirmarEliminacion(event)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-button">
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
</div>


<!-- Modal Agregar -->
<input type="checkbox" id="modal-agregar-toggle" class="modal-checkbox">
<div class="container-modal-agregar" onclick="closeModal('modal-agregar-toggle')">
    <div class="content-modal-agregar" onclick="event.stopPropagation()">
        <div class="modal-header-agregar">
            <h2>Agregar Categoría</h2>
            <label for="modal-agregar-toggle" class="close-button-agregar">✖</label>
        </div>
        <form action="{{url("urlCrudCategoria")}}" method="post" class="formulario-agregar">
        @csrf
            <div class="input-container">
                <label for="nombre-agregar">Nombre:</label>
                <input type="text" id="nombre-agregar" placeholder="Ingrese el nombre" name="Nombre" required>
                @if ($errors->has('Nombre'))
                <div class="error-message">
                    {{ $errors->first('Nombre') }}
                </div>
                @endif
            </div>
            <div class="input-container">
                <label for="descripcion-agregar">Descripción:</label>
                <textarea id="descripcion-agregar" placeholder="Ingrese una descripción" name="Descripcion" required></textarea>
            </div>
            <button type="submit" class="guardar-agregar">Agregar Categoría</button>
        </form>
    </div>
</div>
<!-- Fin modal agregar -->

<!-- Modal de Edición -->
<input type="checkbox" id="modal-editar-toggle" class="modal-checkbox-editar">
<div class="container-modal-editar" onclick="closeModal('modal-editar-toggle')">
    <div class="content-modal-editar" onclick="event.stopPropagation()">
        <div class="modal-header-editar">
            <h2>Editar Categoría</h2>
            <label for="modal-editar-toggle" class="close-button-editar">✖</label>
        </div>
        <form id="editForm" action="" method="post" class="formulario-editar">
            @csrf
            @method('PUT')
            <div class="input-container-editar">
                <label for="editNombre">Nombre:</label>
                <input type="text" id="editNombre" name="Nombre" placeholder="Ingrese el nombre" required>
                @if ($errors->has('Nombre'))
                <div class="error-message">
                    {{ $errors->first('Nombre') }}
                </div>
            @endif
            </div>
            <div class="input-container-editar">
                <label for="editDescripcion">Descripción:</label>
                <textarea id="editDescripcion" name="Descripcion" placeholder="Ingrese una descripción" required></textarea>
            </div>
            <button type="submit" class="guardar-editar">Guardar Cambios</button>
        </form>
    </div>
</div>
<!-- Fin modal editar -->

<x-barra :pagination="$datos->links()"></x-barra>
<script>
    function openEditModal(id) {
        fetch(`/categoria/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                // Rellenar los campos del modal con los datos del registro
                document.getElementById('editNombre').value = data.Nombre;
                document.getElementById('editDescripcion').value = data.Descripcion;
                document.getElementById('editForm').action = `/categoria/${id}`;
                // Abrir el modal
                document.getElementById('modal-editar-toggle').checked = true;
                document.body.classList.add('modal-open'); // Desactiva el scroll
            });
    }

    function confirmarEliminacion(event) {
        const confirmado = confirm('¿Está seguro de que desea eliminar esta categoría?');
        if (!confirmado) {
            event.preventDefault();
        }
        return confirmado;
    }

    function closeModal(modalId) {
        document.getElementById(modalId).checked = false;
        document.body.classList.remove('modal-open'); // Reactiva el scroll
    }

    document.getElementById('modal-agregar-toggle').addEventListener('change', function () {
        if (this.checked) {
            document.body.classList.add('modal-open'); // Desactiva el scroll
        } else {
            document.body.classList.remove('modal-open'); // Reactiva el scroll
        }
    });
</script>

</body>
<br><br>
<x-footer></x-footer>
</html>
