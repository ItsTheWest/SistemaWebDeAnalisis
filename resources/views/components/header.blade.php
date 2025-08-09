@vite('resources/css/header.css')
@vite('resources/js/noti.js')
@vite('resources/js/carro.js')
@vite('resources/js/modal.js')
@vite('resources/css/registroventa.css')
@vite('resources/css/iconperfil.css')

<div class="header"> 
    <h1 href="/urlinicio"><a class="title-menu" href="/urlinicio">El Valle</h1>
    <i class="fa-solid fa-leaf" ></i>
    </a>
    @if(Route::is('proveedor1') or Route::is('proveedor2') or Route::is('proveedor3') or Route::is('proveedor4') or Route::is('proveedor5')  or Route::is('proveedor6') or Route::is('Registroventaunica'))
    <div class="contenedor-h">
        <div class="row">
            <div class="two columns u-pull-right">
                <ul>
                    <li class="submenu" style="margin-left:55%">
                        <i id="icono-carro" class="fa-solid fa-cart-shopping"></i>
                        <div id="carrito" style="display:none;"> <!-- Inicialmente oculto -->
                            <table id="lista-carrito" class="u-full-width">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Nombre</th>
                                        <th>Precio</th>
                                        <th>Cantidad</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <a href="#" id="vaciar-carrito" class="button u-full-width">Vaciar Carrito</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    @endif

    
   
    @php
        $user = Auth::user();
        $empleado = $user->empleado;
    @endphp

    <div class="profile-container">
        <div class="profile-icon" onclick="togglePopup()">
            <i class="fa-solid fa-circle-user" style="font-size: 35px;"></i>
        </div>
        <div class="popup" id="profilePopup">
            <i class="fas fa-user-circle profile-icon-img"></i>
            <p><strong>Nombre:</strong> {{ $empleado->Nombre }} {{ $empleado->Apellido }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Teléfono:</strong> {{ $empleado->Codigo_area }} {{ $empleado->Telefono }}</p>
            <p><strong>Ubicación:</strong> {{ $empleado->sucursales->Ciudad }}</p>        
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <button class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class='bx bxs-log-out'></i>Cerrar sesión
            </button>
        </div>
    </div>
    <script>
        function togglePopup() {
            var popup = document.getElementById("profilePopup");
            popup.classList.toggle("active");
        }
    </script>
</div>




