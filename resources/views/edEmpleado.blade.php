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

    <title>Editar Empleado</title>
    
    @vite('resources/css/e.css')
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<x-header></x-header>
    <section class="form_wrap">

        <section class="cantact_info">
            <section class="info_title">
                <i class="fa-solid fa-pen-to-square"></i>
                <h2>EDITAR <br>EMPLEADO</h2>
            </section>
        </section>

        

            
        <form action="{{ route('empleado.update', $empleado->idEmpleado) }}" method="POST" class="form_contact">
            @csrf
            @method('PUT')
        
            <div class="user_info">
                <p class="subti">Datos del Empleado</p>
                <div class="input-group double">
                    <div class="field">
                        <label for="ci">Cédula</label>
                        <div class="input-container">
                            <input class="form" name="CI" type="text" id="ci" value="{{ $empleado->CI }}" readonly>

                            <i class="fa-solid fa-id-card"></i>
                        </div>
                    </div>
        
                    <div class="field">
                        <label for="nombre">Nombre</label>
                        <div class="input-container">
                            <input class="form" name="Nombre" type="text" id="nombre" value="{{ $empleado->Nombre }}" required>
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </div>
                </div>
        
                <div class="input-group double">
                    <div class="field">
                        <label for="apellido">Apellido</label>
                        <div class="input-container">
                            <input class="form" name="Apellido" type="text" id="apellido" value="{{ $empleado->Apellido }}" required>
                            <i class="fa-solid fa-user"></i>
                        </div>
                        
                    </div>
                    <div class="field">
                        <label for="fecha_ingreso">Fecha de Nacimiento</label>
                        <div class="input-container">
                            <input class="form" name="Fecha_ingreso" type="date" id="fecha_ingreso" value="{{ $empleado->Anio }}-{{ str_pad($empleado->Mes, 2, '0', STR_PAD_LEFT) }}-{{ str_pad($empleado->Dia, 2, '0', STR_PAD_LEFT) }}" required>
                            <i class="fa-solid fa-calendar"></i>
                        </div>
                    </div>
                </div>
        
                <div class="input-group double">
                    <div class="field">
                        <label for="codigo_area">Código de área</label>
                        <select id="codigo_area" name="Codigo_area" required>
                            <option value="0412" {{ $empleado->Codigo_area == '0412' ? 'selected' : '' }}>0412</option>
                            <option value="0414" {{ $empleado->Codigo_area == '0414' ? 'selected' : '' }}>0414</option>
                            <option value="0416" {{ $empleado->Codigo_area == '0416' ? 'selected' : '' }}>0416</option>
                            <option value="0424" {{ $empleado->Codigo_area == '0424' ? 'selected' : '' }}>0424</option>
                            <option value="0426" {{ $empleado->Codigo_area == '0426' ? 'selected' : '' }}>0426</option>
                        </select>
                    </div>
        
                    <div class="field">
                        <label for="telefono">Teléfono</label>
                        <div class="input-container">
                            <input class="form" name="Telefono" type="text" id="telefono" value="{{ $empleado->Telefono }}" required>
                            <i class="fa-solid fa-phone"></i>
                        </div>
                          @if ($errors->has('Telefono'))
        <div class="error-message">
            {{ $errors->first('Telefono') }}
        </div>
    @endif
                        
                    </div>
                </div>
        
                <div class="input-group double">
                    <div class="field">
                        <label for="correo">Correo Electrónico</label>
                        <div class="input-container">
                            <input class="form" name="Correo" type="email" id="correo" value="{{ $empleado->Correo }}" required>
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        @if ($errors->has('Correo'))
                        <div class="error-message">
                            {{ $errors->first('Correo') }}
                        </div>
                    @endif
                    </div>
                    <div class="field">
                        <label for="sucursal">Sucursal</label>
                        <select id="sucursal" name="idSucursal" required>
                            @foreach ($sucursales as $sucursal)
                                <option value="{{ $sucursal->idSucursal }}" {{ $empleado->idSucursal == $sucursal->idSucursal ? 'selected' : '' }}>
                                    {{ $sucursal->Nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
        
                
            </div>
        
            <div class="button-group">
                <button class="button1" id="btnSave" type="submit ">Guardar</button>
                <a href="{{ url('/urlCrudEmpleado') }}" class="cancel-button">Cancelar</a>
            </div>
        </form>
        </section>
    </div>
    


</body>
<br><br>
    <x-footer></x-footer>
</html>
