<div>
@vite(['resources/sass/app.scss', 'resources/js/app.js'])
<html>
<head>
    <meta charset="UTF-8">

    @vite( 'resources/css/menu-style.css')
    @vite('resources/js/menu-script.js')
    <!-- Link -->
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" href="/images/hoja.png">
</head>
<body>
    <div class="sidebar close">
        <div class="logo-details">
            <i class='bx bx-menu' id="btn" ></i>
            
            <span class="logo_name"  >El Valle</span>
        </div>

        <ul class="nav-links">
            <li>
                <a href="/urlinicio">
                <i class="fa-solid fa-house" style="font-size: 22px;"></i>
                    <span class="link_name">Inicio</span>
                </a>
                <ul class="sub-menu blank">
                    <li><a class="link_name" href="#">Inicio</a></li>
                </ul>
            </li>
            <li>
            <div class="iocn-link">
                    <a>
                    <i class="fa-solid fa-tag"style="font-size: 22px;"></i>
                        <span class="link_name">Ventas</span>
                    </a>
                    <i class='bx bxs-chevron-down arrow'></i>
                </div>
                <ul class="sub-menu">
                    <li><a class="link_name" >Ventas</a></li>
                    <li><a href="/urlCargar-Regsitro">Carga / Registro</a></li>
                  
                    <li><a href="/urlHistorial">Historial</a></li>
                </ul>
            </li>
            @if(Auth::user()->role == 1 || Auth::user()->role == 2)
            <li>
                <div class="iocn-link">
                    <a href="#">
                    <i class='bx bxs-bar-chart-alt-2' style="font-size: 24px;" ></i>
                        <span class="link_name">Estadística</span>
                    </a>
                    <i class='bx bxs-chevron-down arrow'></i>
                </div>
                <ul class="sub-menu">
                    <li><a class="link_name" href="#">Estadísticas</a></li>
                    <li><a href="/urlEstadistica/create">Categorias</a></li>
                    <li><a href="/urllistaproductos">Productos</a></li>
                   
                </ul>
            </li>
            @endif

            @if(Auth::user()->role == 1 || Auth::user()->role == 2)
            <li>
                <a href="/urlordencompra">
                <i class="fa-solid fa-clipboard-check" style="font-size: 21px;"></i>
                    <span class="link_name">Orden de compra</span>
                </a>
                <ul class="sub-menu blank">
                    <li><a class="link_name" href="/urlordencompra">Orden de compra</a></li>
                </ul>
            </li>
            @endif

            @if(Auth::user()->role == 1)
            <li>
                <div class="iocn-link">
                    <a href="#">
                    <i class="fa-solid fa-gear" style="font-size: 21px;"></i>
                        <span class="link_name">Gestión</span>
                    </a>
                    <i class='bx bxs-chevron-down arrow'></i>
                </div>
                <ul class="sub-menu">
                    <li><a class="link_name" href="#">Gestion</a></li>
                    <li><a href="/urlCrudEmpleado">Empleados</a></li>
                    <li><a href="/urlCrudProveedor">Proveedores</a></li>
                    <li><a href="/urlCrudProducto">Productos</a></li>
                    <li><a href="/urlCrudCategoria">Categorias</a></li>
                    <li><a href="/urlCrudSucursal">Sucursales</a></li>
                </ul>
            </li>
            @endif
        </ul>

        <div class="profile-details">
    <div class="profile-content-icon">
        
            <i class="bi bi-person-circle" style="font-size: 50px; color: white; padding-left: 20px;"></i>
    <!-- Ícono de usuario de Bootstrap envuelto en enlace -->
    </div>
    <div class="name-job">
    <div class="profile_name">
        @if(Auth::user()->role == 1)
            Administrador
        @elseif(Auth::user()->role == 2)
            Gerente
        @elseif(Auth::user()->role == 3)
            Empleado
        @else
            Usuario
        @endif
    </div>
</div>
</div>

   

    <script src="menu-script.js"></script>
</body>
</html>
</div>