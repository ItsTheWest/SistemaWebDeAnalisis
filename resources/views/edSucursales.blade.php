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
    <title>Editar Sucursal</title>
    
    @vite('resources/css/e.css')
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<x-header></x-header>
    <section class="form_wrap">
        <section class="cantact_info">
            <section class="info_title">
                <i class="fa-solid fa-pen-to-square"></i>
            <h2>EDITAR <br>SUCURSAL</h2>
            </section>
        </section>

        <form action="{{ route('sucursale.update', $sucursal->idSucursal) }}" method="post" class="form_contact">
            @csrf
            @method('PUT')
    
            <div class="user_info">
                <p class="subti">Datos básicos</p>
                <div class="input-group double">
                    <div class="field">
                        <label for="RIF">RIF</label>
                        <div class="input-container">
                            <input class="form" name="RIF" type="text" id="RIF" value="{{ $sucursal->RIF }}" required pattern="[VJGC-D]-\d{8}-\d" title="Formato válido: V-12345678-9, J-12345678-9, C-12345678-9, D-12345678-9">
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
                            <input class="form" name="Nombre" type="text" id="Nombre" value="{{ $sucursal->Nombre }}" required>
                            <i class="fa-solid fa-signature"></i>
                        </div>
                    </div>
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="Correo">Correo electrónico</label>
                        <div class="input-container">
                            <input class="form" name="Correo" type="email" id="Correo" value="{{ $sucursal->Correo }}" required>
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
                                <option value="0412" {{ $sucursal->Codigo_area == '0412' ? 'selected' : '' }}>0412</option>
                                <option value="0414" {{ $sucursal->Codigo_area == '0414' ? 'selected' : '' }}>0414</option>
                                <option value="0416" {{ $sucursal->Codigo_area == '0416' ? 'selected' : '' }}>0416</option>
                                <option value="0424" {{ $sucursal->Codigo_area == '0424' ? 'selected' : '' }}>0424</option>
                                <option value="0426" {{ $sucursal->Codigo_area == '0426' ? 'selected' : '' }}>0426</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="Telefono">Teléfono / Celular</label>
                        <div class="input-container">
                            <input class="form" name="Telefono" type="text" id="Telefono" value="{{ $sucursal->Telefono }}" required pattern="\d{7}" title="Ingrese un número telefónico válido (7 dígitos)">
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
                        <label for="Estado">Estado</label>
                        <div class="input-group">
                            <select id="Estado" name="Estado">
                                <option value="Amazonas" {{ $sucursal->Estado == 'Amazonas' ? 'selected' : '' }}>Amazonas</option>
                                <option value="Anzoategui" {{ $sucursal->Estado == 'Anzoategui' ? 'selected' : '' }}>Anzoátegui</option>
                                <option value="Apure" {{ $sucursal->Estado == 'Apure' ? 'selected' : '' }}>Apure</option>
                                <option value="Aragua" {{ $sucursal->Estado == 'Aragua' ? 'selected' : '' }}>Aragua</option>
                                <option value="Barinas" {{ $sucursal->Estado == 'Barinas' ? 'selected' : '' }}>Barinas</option>
                                <option value="Bolivar" {{ $sucursal->Estado == 'Bolivar' ? 'selected' : '' }}>Bolívar</option>
                                <option value="Crabobo" {{ $sucursal->Estado == 'Crabobo' ? 'selected' : '' }}>Carabobo</option>
                                <option value="Cojedes" {{ $sucursal->Estado == 'Cojedes' ? 'selected' : '' }}>Cojedes</option>
                                <option value="Delta Amacuro" {{ $sucursal->Estado == 'Delta Amacuro' ? 'selected' : '' }}>Delta Amacuro</option>
                                <option value="Distrito Capital" {{ $sucursal->Estado == 'Distrito Capital' ? 'selected' : '' }}>Distrito Capital</option>
                                <option value="Falcon" {{ $sucursal->Estado == 'Falcon' ? 'selected' : '' }}>Falcón</option>
                                <option value="Guarico" {{ $sucursal->Estado == 'Guarico' ? 'selected' : '' }}>Guárico</option>
                                <option value="Lara" {{ $sucursal->Estado == 'Lara' ? 'selected' : '' }}>Lara</option>
                                <option value="Merida" {{ $sucursal->Estado == 'Merida' ? 'selected' : '' }}>Mérida</option>
                                <option value="Miranda" {{ $sucursal->Estado == 'Miranda' ? 'selected' : '' }}>Miranda</option>
                                <option value="Monagas" {{ $sucursal->Estado == 'Monagas' ? 'selected' : '' }}>Monagas</option>
                                <option value="Nueva Esparta" {{ $sucursal->Estado == 'Nueva Esparta' ? 'selected' : '' }}>Nueva Esparta</option>
                                <option value="Portuguesa" {{ $sucursal->Estado == 'Portuguesa' ? 'selected' : '' }}>Portuguesa</option>
                                <option value="Sucre" {{ $sucursal->Estado == 'Sucre' ? 'selected' : '' }}>Sucre</option>
                                <option value="Tachira" {{ $sucursal->Estado == 'Tachira' ? 'selected' : '' }}>Táchira</option>
                                <option value="Trujillo" {{ $sucursal->Estado == 'Trujillo' ? 'selected' : '' }}>Trujillo</option>
                                <option value="La Guaira" {{ $sucursal->Estado == 'La Guaira' ? 'selected' : '' }}>La Guaira</option>
                                <option value="Yaracuy" {{ $sucursal->Estado == 'Yaracuy' ? 'selected' : '' }}>Yaracuy</option>
                                <option value="zulia" {{ $sucursal->Estado == 'zulia' ? 'selected' : '' }}>Zulia</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label for="Ciudad">Ciudad</label>
                        <div class="input-container">
                            <input class="form" name="Ciudad" type="text" id="Ciudad" value="{{ $sucursal->Ciudad }}" required>
                            <i class="fa-solid fa-city"></i>
                        </div>
                    </div>
                </div>

                <div class="input-group double">
                    <div class="field">
                        <label for="Codigo_postal">Código postal</label>
                        <div class="input-container">
                            <input class="form" name="Codigo_postal" type="text" id="Codigo_postal" value="{{ $sucursal->Codigo_postal }}" required pattern="\d{4}" title="Ingrese exactamente 4 dígitos">
                            <i class="fa-solid fa-envelope-open-text"></i>
                        </div>
                    </div>
                    <div class="field">
                      
                    </div>
                </div>
            </div>

            <div class="button-group">
                <button class="button1" id="btnSave" type="submit">Guardar</button>
                <a href="/urlCrudSucursal" class="cancel-button">Cancelar</a>
            </div>
        </form>
    </section>
</body>
<br><br>
<x-footer></x-footer>
</html>