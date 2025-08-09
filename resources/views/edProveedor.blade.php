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

    <title>Editar Proveedor</title>
    
    @vite('resources/css/e.css')
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<x-header></x-header>
    <section class="form_wrap">
        <section class="cantact_info">
            <section class="info_title">
                <i class="fa-solid fa-pen-to-square"></i>
            <h2>EDITAR <br>PROVEEDOR</h2>
            </section>
        </section>

        <form action="{{ route('proveedor.update', $proveedor->idProveedor) }}" method="post" class="form_contact">
            @csrf
            @method('PUT')
    
            <div class="user_info">
                <p class="subti">Datos básicos</p>
                <div class="input-group double">
                    <div class="field">
                        <label for="RIF">RIF</label>
                        <div class="input-container">
                            <input class="form" name="RIF" type="text" id="RIF" value="{{ $proveedor->RIF }}" required pattern="[VJGC-D]-\d{8}-\d" title="Formato válido: V-12345678-9, J-12345678-9, C-12345678-9, D-12345678-9">
                            <i class="fa-solid fa-tag"></i>
                        </div>
                        @if ($errors->has('RIF'))
                            <div class="error-message">
                                {{ $errors->first('RIF') }}
                            </div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="Nombre">Nombre</label>
                        <div class="input-container">
                            <input class="form" name="Nombre" type="text" id="Nombre" value="{{ $proveedor->Nombre }}" required>
                            <i class="fa-solid fa-signature"></i>
                        </div>
                        @if ($errors->has('Nombre'))
                <div class="error-message">
                    {{ $errors->first('Nombre') }}
                </div>
            @endif
                
                    </div>
                    
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="Correo">Correo electrónico</label>
                        <div class="input-container">
                            <input class="form" name="Correo" type="email" id="Correo" value="{{ $proveedor->Correo }}" required>
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        @if ($errors->has('Correo'))
                        <div class="error-message">
                            {{ $errors->first('Correo') }}
                        </div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="Codigo_area">Código de área</label>
                        <div class="input-group">
                            <select id="Codigo_area" name="Codigo_area">
                                <option value="0412" {{ $proveedor->Codigo_area == '0412' ? 'selected' : '' }}>0412</option>
                                <option value="0414" {{ $proveedor->Codigo_area == '0414' ? 'selected' : '' }}>0414</option>
                                <option value="0416" {{ $proveedor->Codigo_area == '0416' ? 'selected' : '' }}>0416</option>
                                <option value="0424" {{ $proveedor->Codigo_area == '0424' ? 'selected' : '' }}>0424</option>
                                <option value="0426" {{ $proveedor->Codigo_area == '0426' ? 'selected' : '' }}>0426</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="Telefono">Teléfono / Celular</label>
                        <div class="input-container">
                            <input class="form" name="Telefono" type="text" id="Telefono" value="{{ $proveedor->Telefono }}" required pattern="\d{7}" title="Ingrese un número telefónico válido (7 dígitos)">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        @if ($errors->has('Telefono'))
                        <div class="error-message">
                            {{ $errors->first('Telefono') }}
                        </div>
                        @endif
                    </div>
                    <div class="field">

                    </div>
                </div>

                <hr>
                <p class="subti">Dirección</p>
                <div class="input-group double">
                    <div class="field">
                        <label for="opciones">Estado</label>
                        <div class="input-group">
                            <select id="opciones" name="Estado">
                                <option value="Amazonas" {{ $proveedor->Estado == 'Amazonas' ? 'selected' : '' }}>Amazonas</option>
                                <option value="Anzoategui" {{ $proveedor->Estado == 'Anzoategui' ? 'selected' : '' }}>Anzoátegui</option>
                                <option value="Apure" {{ $proveedor->Estado == 'Apure' ? 'selected' : '' }}>Apure</option>
                                <option value="Aragua" {{ $proveedor->Estado == 'Aragua' ? 'selected' : '' }}>Aragua</option>
                                <option value="Barinas" {{ $proveedor->Estado == 'Barinas' ? 'selected' : '' }}>Barinas</option>
                                <option value="Bolivar" {{ $proveedor->Estado == 'Bolivar' ? 'selected' : '' }}>Bolívar</option>
                                <option value="Crabobo" {{ $proveedor->Estado == 'Crabobo' ? 'selected' : '' }}>Carabobo</option>
                                <option value="Cojedes" {{ $proveedor->Estado == 'Cojedes' ? 'selected' : '' }}>Cojedes</option>
                                <option value="Delta Amacuro" {{ $proveedor->Estado == 'Delta Amacuro' ? 'selected' : '' }}>Delta Amacuro</option>
                                <option value="Distrito Capital" {{ $proveedor->Estado == 'Distrito Capital' ? 'selected' : '' }}>Distrito Capital</option>
                                <option value="Falcon" {{ $proveedor->Estado == 'Falcon' ? 'selected' : '' }}>Falcón</option>
                                <option value="Guarico" {{ $proveedor->Estado == 'Guarico' ? 'selected' : '' }}>Guárico</option>
                                <option value="Lara" {{ $proveedor->Estado == 'Lara' ? 'selected' : '' }}>Lara</option>
                                <option value="Merida" {{ $proveedor->Estado == 'Merida' ? 'selected' : '' }}>Mérida</option>
                                <option value="Miranda" {{ $proveedor->Estado == 'Miranda' ? 'selected' : '' }}>Miranda</option>
                                <option value="Monagas" {{ $proveedor->Estado == 'Monagas' ? 'selected' : '' }}>Monagas</option>
                                <option value="Nueva Esparta" {{ $proveedor->Estado == 'Nueva Esparta' ? 'selected' : '' }}>Nueva Esparta</option>
                                <option value="Portuguesa" {{ $proveedor->Estado == 'Portuguesa' ? 'selected' : '' }}>Portuguesa</option>
                                <option value="Sucre" {{ $proveedor->Estado == 'Sucre' ? 'selected' : '' }}>Sucre</option>
                                <option value="Tachira" {{ $proveedor->Estado == 'Tachira' ? 'selected' : '' }}>Táchira</option>
                                <option value="Trujillo" {{ $proveedor->Estado == 'Trujillo' ? 'selected' : '' }}>Trujillo</option>
                                <option value="La Guaira" {{ $proveedor->Estado == 'La Guaira' ? 'selected' : '' }}>La Guaira</option>
                                <option value="Yaracuy" {{ $proveedor->Estado == 'Yaracuy' ? 'selected' : '' }}>Yaracuy</option>
                                <option value="zulia" {{ $proveedor->Estado == 'zulia' ? 'selected' : '' }}>Zulia</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label for="Ciudad">Ciudad</label>
                        <div class="input-container">
                            <input class="form" name="Ciudad" type="text" id="Ciudad" value="{{ $proveedor->Ciudad }}" required>
                            <i class="fa-solid fa-city"></i>
                        </div>
                    </div>
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="Codigo_postal">Código postal</label>
                        <div class="input-container">
                            <input class="form" name="Codigo_postal" type="text" id="Codigo_postal" value="{{ $proveedor->Codigo_postal }}" required pattern="\d{4}" title="Ingrese exactamente 4 dígitos">
                            <i class="fa-solid fa-envelope-open-text"></i>
                        </div>
                    </div>
                    <div class="field">
                    </div>
                </div>
            </div>

            <div class="button-group">
                <button class="button1" id="btnSave" type="submit">Guardar</button>
                <a href="/urlCrudProveedor" class="cancel-button">Cancelar</a>
            </div>
        </form>
    </section>
</body>
<br>
<x-footer></x-footer>
</html>