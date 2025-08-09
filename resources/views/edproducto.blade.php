<x-menu></x-menu>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet"> <!--esto cambia toda la fuente-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Editar Producto</title>
    @vite('resources/css/e.css')
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<x-header></x-header>
    <section class="form_wrap">
        <section class="cantact_info">
            <section class="info_title">
                <i class="fa-solid fa-pen-to-square"></i>
                <h2>EDITAR <br>PRODUCTO</h2>
            </section>
        </section>

        <form action="{{ route('producto.update', $producto->idProducto) }}" method="POST" enctype="multipart/form-data" class="form_contact">
            @csrf
            @method('PUT')
            <div class="user_info">
                <p class="subti">Datos del Producto</p>
                <div class="input-group double">
                    <div class="field">
                        <label for="nombre">Nombre</label>
                        <div class="input-container">
                            <input class="form" name="Nombre" type="text" id="nombre" value="{{ $producto->Nombre }}" required>
                            <i class="fa-solid fa-signature"></i>
                        </div>
                        @if ($errors->has('Nombre'))
                        <div class="error-message">
                            {{ $errors->first('Nombre') }}
                        </div>
                        @endif
                    </div>
                    <div class="field">
                        <label for="precio">Precio Unitario</label>
                        <div class="input-container">
                            <input class="form" name="Precio" type="number" id="precio" value="{{ $producto->Precio }}" required>
                            <i class="fa-solid fa-dollar-sign"></i>
                        </div>
                        @if ($errors->has('Precio'))
                        <div class="error-message">
                            {{ $errors->first('Precio') }}
                        </div>
                        @endif
                    </div>
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="cantidad">Cantidad</label>
                        <div class="input-container">
                            <input class="form" name="Cantidad" type="number" id="cantidad" value="{{ $producto->Cantidad }}" required>
                            <i class="fa-solid fa-arrow-up-wide-short"></i>
                        </div>
                        @if ($errors->has('Cantidad'))
                        <div class="error-message">
                            {{ $errors->first('Cantidad') }}
                        </div>
                        @endif
                    </div>
                    <div class="field">
                        <label for="cantidad_min">Cantidad Mínima</label>
                        <div class="input-container">
                            <input class="form" name="Cantidad_min" type="number" id="cantidad_min" value="{{ $producto->Cantidad_min }}" required>
                            <i class="fa-solid fa-arrow-up-wide-short"></i>
                        </div>
                        @if ($errors->has('Cantidad_min'))
        <div class="error-message">
            {{ $errors->first('Cantidad_min') }}
        </div>
        @endif
                    </div>
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="imagen">Imagen</label>
                        <div class="input-container">
                            <input class="form-control" name="Imagen" type="file" id="imagen" accept="image/*" value="{{ $producto->Imagen }}">
                            <i class="fa-solid fa-image"></i>
                        </div>
                    </div>
                    <div class="field">
                        <label for="descripcion">Descripción</label>
                        <div class="input-container">
                            <textarea class="form" name="Descripcion" id="descripcion" required>{{ $producto->Descripcion }}</textarea>
                            <i class="fa-solid fa-comment-dots"></i>
                        </div>
                    </div>
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="categoria">Categoría</label>
                        <select id="categoria" name="idCategoria" required>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->idCategoria }}" {{ $producto->idCategoria == $categoria->idCategoria ? 'selected' : '' }}>
                                    {{ $categoria->Nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                      
                    </div>
                </div>
            </div>
            <br><br>
            <div class="button-group">
                <button class="button1" id="btnSave" type="submit">Guardar</button>
                <a href="{{ url('/urlCrudProducto') }}" class="cancel-button">Cancelar</a>
            </div>
        </form>
    </section>
</body>
<br><br>
<x-footer></x-footer>
</html>