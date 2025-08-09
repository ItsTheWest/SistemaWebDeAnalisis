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
   
    <title>Añadir Producto</title>
    
    @vite('resources/css/a.css')
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<x-header></x-header>
    <section class="form_wrap">
        <section class="cantact_info">
            <section class="info_title">
            <i class="fa-solid fa-cart-plus"></i>
                <h2>AÑADIR <br>PRODUCTO</h2>
            </section>
        </section>

        <form action="{{url("urlCrudProducto")}}"  enctype="multipart/form-data"  method="post" class="form_contact">
            @csrf
            <div class="user_info">
                <p class="subti">Datos básicos</p>
                <!-- Cédula y Nombre y Apellido alineados horizontalmente -->
                <div class="input-group double">
                    <div class="field">
                        <label for="nombre">Nombre</label>
                        <div class="input-container">
                            <input class="form" name="Nombre" type="text" id="nombre"  required >
                            <i class="fa-solid fa-signature"></i>
                        </div>
                        @if ($errors->has('Nombre'))
                        <div class="error-message">
                            {{ $errors->first('Nombre') }}
                        </div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="phone">Precio Unitario</label>
                        <div class="input-container">
                            <input class="form" name="Precio" type="number" id="phone" clas="form-control" required>
                            <i class="fa-solid fa-dollar-sign"></i>
                        </div>
                        @if ($errors->has('Precio'))
                        <div class="error-message">
                            {{ $errors->first('Precio') }}
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Teléfono y Correo alineados horizontalmente -->
                <div class="input-group double">
                    <div class="field">
                        <label for="email">Cantidad</label>
                        <div class="input-container">
                            <input class="form" name="Cantidad" type="number"  required>
                            <i class="fa-solid fa-arrow-up-wide-short"></i>
                        </div>
                        @if ($errors->has('Cantidad'))
                        <div class="error-message">
                            {{ $errors->first('Cantidad') }}
                        </div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="email">Cantidad Minima</label>
                        <div class="input-container">
                            <input class="form" name="Cantidad_min" type="number"required>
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
                            <input class="form-control" name="Imagen" type="file" id="imagen" accept="image/*" required>
                            <i class="fa-solid fa-image"></i>
                        </div>
                    </div>

                    <div class="field">
                        <label for="email">Descripción</label>
                        <div class="input-container">
                            <textarea class="form" name="Descripcion" type="textarea" id="contra" required></textarea>
                            <i class="fa-solid fa-comment-dots"></i>
                        </div>
                    </div>
                </div>
                <!-- Departamento, alineado debajo -->
                <div class="input-group double">
                    <div class="field">
                        <label for="opciones">Categorías</label>
                        <div class="input-group">
                            <select name="idCategoria" id="opciones">
                                @foreach ($dataopc as $cat)
                                <option value="{{$cat->idCategoria}}"->{{$cat->Nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="field">
                       
                    </div>
                </div>
                <br>
            </div>

            <div class="button-group">
                <button class="button1" id="btnSave">Guardar</button>
                <a href="/urlCrudProducto" class="cancel-button ">Cancelar</a>
            </div>
        </form>
    </section>
</body>  
<br><br>
<x-footer></x-footer>
</html>
