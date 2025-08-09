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

    <title>Añadir Proveedor</title>
    
    @vite('resources/css/a.css')
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<x-header></x-header>
    <section class="form_wrap">
        <section class="cantact_info">
            <section class="info_title">
            <i class="fa-solid fa-user-plus"></i>
            <h2>AÑADIR <br>PROVEEDOR</h2>
            </section>
        </section>

        <form action="{{url("urlCrudProveedor")}}" method="post" class="form_contact">
        @csrf
            
    
      
    <div class="user_info">
    <p class="subti">Datos básicos</p>
 

       <div class="input-group double" >
        
        <div class="field">
            <label for="rif">RIF</label>
            <div class="input-container">
                <input class="form" name="RIF" type="text" id="rif" required pattern="[VJGC-D]-\d{8}-\d" title="Formato válido: V-12345678-9, J-12345678-9, C-12345678-9, D-12345678-9">
                <i class="fa-solid fa-tag"></i>
            </div>
            @if ($errors->has('RIF'))
                <div class="error-message">
                    {{ $errors->first('RIF') }}
                </div>
            @endif
        </div>

            <div class="field" >
                <label for="email">Nombre</label>
                <div class="input-container">
                <input class="form" name="Nombre" type="text" id="contra" required pattern="[A-Za-zÀ-ÿ\s]+" title="Ingrese solo letras y espacios, sin caracteres especiales">
                <i class="fa-solid fa-signature"></i>
                </div>
                @if ($errors->has('Nombre'))
                <div class="error-message">
                    {{ $errors->first('Nombre') }}
                </div>
            @endif
                
            </div>


        </div>

        <!-- Teléfono y Correo alineados horizontalmente -->
        <div class="input-group double">
        <div class="field">
                <label for="phone">Correo electrónico</label>
                <div class="input-container">
                <input class="form" name="Correo" type="email" id="phone"   required>
                <i class="fa-solid fa-envelope"></i>
                </div>
                @if ($errors->has('Correo'))
                <div class="error-message">
                    {{ $errors->first('Correo') }}
                </div>
            @endif
            </div>

            <div class="field">
               
                <label for="opciones">Código de area</label>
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
        </div>
        <div class="input-group double">
        <div class="field">
        <label for="email">Teléfono / Celular</label>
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
        <option value="Amazonas">Amazonas</option>
        <option value="Anzoategui">Anzoátegui</option>
        <option value="Apure">Apure</option>
        <option value="Aragua">Aragua</option>
        <option value="Barinas">Barinas</option>
        <option value="Bolivar">Bolívar</option>
        <option value="Crabobo">Carabobo</option>
        <option value="Cojedes">Cojedes</option>
        <option value="Delta Amacuro">Delta Amacuro</option>
        <option value="Distrito Capital">Distrito Capital</option>
        <option value="Falcon">Falcón</option>
        <option value="Guarico">Guárico</option>
        <option value="Lara">Lara</option>
        <option value="Merida">Mérida</option>
        <option value="Miranda">Miranda</option>
        <option value="Monagas">Monagas</option>
        <option value="Nueva Esparta">Nueva Esparta</option>
        <option value="Portuguesa">Portuguesa</option>
        <option value="Sucre">Sucre</option>
        <option value="Tachira">Táchira</option>
        <option value="Trujillo">Trujillo</option>
        <option value="La Guaira">La Guaira</option>
        <option value="Yaracuy">Yaracuy</option>
        <option value="zulia">Zulia</option>
            </select>
        </div>
            </div>

            <div class="field">
                <label for="email">Ciudad</label>
                <div class="input-container">
                <input class="form" name="Ciudad" type="phone" id="telefono" required>
                <i class="fa-solid fa-city"></i>
                </div>
            </div>
        </div>
     
        <div class="input-group double">
        <div class="field">
        <label for="email">Codigo postal</label>
                <div class="input-container">
                <input class="form" name="Codigo_postal" type="tel" id="telefono" required pattern="\d{4}" title="Ingrese exactamente 4 dígitos">
                <i class="fa-solid fa-envelope-open-text"></i>
                </div>
            </div>

            <div class="field">
              
            </div>
        </div>
   
    </div>
 
    <div class="button-group">
        <button class="button1" id="btnSave" type="submit ">Guardar</button>
        <a href="/urlCrudProveedor" class="cancel-button ">Cancelar</a>
    </div>
</form>
    </section>
   
</body>
<br><br>

    <x-footer></x-footer>
</html>
