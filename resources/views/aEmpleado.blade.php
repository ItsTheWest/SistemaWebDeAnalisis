<x-menu></x-menu>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Añadir Empleado</title>
    @vite('resources/css/a.css')
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .error-message {
            color: red;
            font-size: 0.85rem;
            margin-top: 5px;
            text-align: left;
        }

        @media screen and (max-width: 768px) {
            .error-message {
                font-size: 0.75rem;
                margin-top: 4px;
            }
        }
    </style>
</head>
<body>
    <x-header></x-header>
    <section class="form_wrap">

        <section class="cantact_info">
            <section class="info_title">
                <i class="fa-solid fa-user-plus"></i>
                <h2>AÑADIR <br>EMPLEADO</h2>
            </section>
        </section>

        <form action="{{url('urlCrudEmpleado')}}" method="post" class="form_contact">
            @csrf
            
            <p class="subti">Datos básicos</p>
            <br>
            <div class="user_info">
                <!-- Cédula y Nombre alineados horizontalmente -->
                <div class="input-group double">
                    <div class="field">
                        <label for="cedula">Cédula</label>
                        <div class="input-container">
                            <input class="form" name="CI" type="number" id="cedula" required>
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        @if ($errors->has('CI'))
                            <div class="error-message">
                                {{ $errors->first('CI') }}
                            </div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="nombre">Nombre</label>
                        <div class="input-container">
                            <input class="form" name="Nombre" type="text" id="nombre" required pattern="[A-Za-zÀ-ÿ\s]+" title="Ingrese solo letras y espacios, sin caracteres especiales">
                            <i class="fa-solid fa-signature"></i>
                        </div>
                    </div>
                </div>

                <!-- Apellido y Correo alineados horizontalmente -->
                <div class="input-group double">
                    <div class="field">
                        <label for="apellido">Apellido</label>
                        <div class="input-container">
                            <input class="form" name="Apellido" type="text" id="apellido" required pattern="[A-Za-zÀ-ÿ\s]+" title="Ingrese solo letras y espacios, sin caracteres especiales">
                            <i class="fa-solid fa-signature"></i>
                        </div>
                    </div>

                    <div class="field">
                        <label for="correo">Correo electrónico</label>
                        <div class="input-container">
                            <input class="form" name="Correo" type="email" id="correo" required>
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        @if ($errors->has('Correo'))
                            <div class="error-message">
                                {{ $errors->first('Correo') }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Código de área y Teléfono alineados horizontalmente -->
                <div class="input-group double">
                    <div class="field">
                        <label for="opciones">Código de área</label>
                        <div class="input-group">
                            <select id="opciones" name="Codigo_area">
                                <option value="0412">0412</option>
                                <option value="0414">0414</option>
                                <option value="0416">0416</option>
                                <option value="0424">0424</option>
                                <option value="0426">0426</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label for="telefono">Teléfono / Celular</label>
                        <div class="input-container">
                            <input class="form" name="Telefono" type="tel" id="telefono" required pattern="\d{7}" title="Ingrese un número telefónico válido (7 dígitos)">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        @if ($errors->has('Telefono'))
        <div class="error-message">
            {{ $errors->first('Telefono') }}
        </div>
    @endif
                    </div>
                </div>

                <!-- Sucursales y Fecha de nacimiento alineados horizontalmente -->
                <div class="input-group double">
                    <div class="field">
                        <label for="sucursal">Sucursales</label>
                        <div class="input-group">
                            <select name="idSucursal" id="sucursal" required>
                                @foreach ($datos as $sucursal)
                                    <option value="{{$sucursal->idSucursal}}">{{$sucursal->Nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label for="fecha">Fecha de nacimiento</label>
                        <div class="input-container">
                            <input type="date" id="fecha" name="fecha" min="1900-01-01" max="2006-12-31" required>
                            <i class="fa-solid fa-calendar"></i>
                        </div>
                    </div>
                </div>

                <!-- Contraseña y Confirmar Contraseña alineados horizontalmente -->
                <div class="input-group double">
                    <div class="field">
                        <label for="password">Contraseña</label>
                        <div class="input-container">
                            <input class="form" name="password" type="password" id="password" required>
                            <i class="fa-solid fa-lock"></i>
                        </div>
                    </div>

                    <div class="field">
                        <label for="confirm_password">Confirmar Contraseña</label>
                        <div class="input-container">
                            <input class="form" name="confirm_password" type="password" id="confirm_password" required>
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        @if ($errors->has('confirm_password'))
                <div class="error-message">
                        {{ $errors->first('confirm_password') }}
                    </div>
                @endif
                    </div>
                    

                </div>

                

                <!-- Rol del Empleado y Respuesta a Pregunta Secreta alineados horizontalmente -->
                <div class="input-group double">
                    <div class="field">
                        <label for="role">Rol del Empleado</label>
                        <div class="input-container">
                            <select id="role" name="role" required>
                                <option value="1">Administrador</option>
                                <option value="2">Gerente</option>
                                <option value="3">Empleado</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label for="secret_answer">Respuesta a la Pregunta Secreta</label>
                        <div class="input-container">
                            <input class="form" name="secret_answer" type="text" id="secret_answer" required>
                            <i class="fa-solid fa-question-circle"></i>
                        </div>
                        <p class="dialog">Pregunta: Segundo apellido materno</p>
                    </div>
                </div>
            </div>

            <div class="button-group">
                <button class="button1" id="btnSave">Guardar</button>
                <a href="/urlCrudEmpleado" class="cancel-button">Cancelar</a>
            </div>
        </form>
    </section>
  
</body>
<br>
<br>
<x-footer></x-footer>
</html>
