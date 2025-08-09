<x-menu></x-menu>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/custom.css')
    @vite('resources/css/normalize.css')
    @vite('resources/css/skeleton.css')
    @vite('resources/js/carro.js')
    @vite('resources/js/modal.js')
    @vite('resources/css/registroventa.css')
    <title>Registro de venta</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   
</head>

<body>

    <x-header></x-header>
    <br>
    <br>


    <div class="imagen-con-texto">
        <img src="/imgCarrito/hero.jpg" alt="background image" class="hero">
        <div class="texto">
            Registro de ventas<br>
        </div>
        <div class="subtexto">
            <p>Indique sus productos</p>
        </div>

    </div>

    <div class="barra">
    <div class="container">
        <div class="row">
            <div class="four columns icono icono1">
                <img src="/imgCarrito/icono1.png" alt="background image">
                <p>Realiza el pedido de manera fácil</p>
            </div>
            <div class="four columns icono icono2">
                <img src="/imgCarrito/icono2.png" alt="background image">
                <p>Tu pedido <br> es nuestra prioridad</p>
            </div>
            <div class="four columns icono icono3">
                <img src="/imgCarrito/icono3.png" alt="background image">
                <p>La rapidez que necesitas  con la calidad que mereces</p>
            </div>
        </div>
    </div>
</div>

    
    <div id="lista-cursos" class="container">
        <h1 id="encabezado" class="encabezado" style="font-size:60px">PRODUCTOS</h1>
        <div class="row">
            <div class="four columns">
                <div class="card">
                    <img src="imgCarrito/pro1.jpg" class="imagen-curso u-full-width">
                    <div class="info-card">
                        <h4>Coca-Cola 2lt </h4>
                        <p>Bebida</p>
                       
                        <p class="precio"><span class="u-pull-right ">$3</span></p>
                        <a href="#" class="u-full-width button-primary button input agregar-carrito" data-id="1">Agregar Al Carrito</a>
                    </div>
                </div> <!--.card-->
            </div>
            <div class="four columns">
                <div class="card">
                    <img src="imgCarrito/pro2.png" class="imagen-curso u-full-width">
                    <div class="info-card">
                        <h4>Doritos 150gr</h4>
                        <p>Refrigerios</p>
                      
                        <p class="precio"><span class="u-pull-right ">$2.5</span></p>
                        <a href="#" class="u-full-width button-primary button input agregar-carrito" data-id="2">Agregar Al Carrito</a>
                    </div>
                </div>
            </div>
            <div class="four columns">
                <div class="card">
                    <img src="imgCarrito/pro3.jpeg" class="imagen-curso u-full-width">
                    <div class="info-card">
                        <h4>Harina 1kg</h4>
                        <p>Granos Y Cereales</p>
                      
                        <p class="precio"><span class="u-pull-right ">$1</span></p>
                        <a href="#" class="u-full-width button-primary button input agregar-carrito" data-id="3">Agregar Al Carrito</a>
                    </div>
                </div> <!--.card-->
            </div>

        </div> <!--.row-->
        <div class="row">
            <div class="four columns">
                <div class="card">
                    <img src="imgCarrito/pro4.jpg" class="imagen-curso u-full-width">
                    <div class="info-card">
                        <h4>Tomate 1kg</h4>
                        <p>Vegetales</p>
                      
                        <p class="precio"><span class="u-pull-right ">$1</span></p>
                        <a href="#" class="u-full-width button-primary button input agregar-carrito" data-id="4">Agregar Al Carrito</a>
                    </div>
                </div> <!--.card-->
            </div>
            <div class="four columns">
                <div class="card">
                    <img src="imgCarrito/pro5.jpg" class="imagen-curso u-full-width">
                    <div class="info-card">
                        <h4>Cloro 3N 1lt</h4>
                        <p>Aseo y Limpieza</p>
                    
                        <p class="precio"><span class="u-pull-right ">$1</span></p>
                        <a href="#" class="u-full-width button-primary button input agregar-carrito" data-id="5">Agregar Al Carrito</a>
                    </div>
                </div> <!--.card-->
            </div>
            <div class="four columns">
                <div class="card">
                    <img src="imgCarrito/pro6.png" class="imagen-curso u-full-width">
                    <div class="info-card">
                        <h4>Pollo</h4>
                        <p>Carne</p>
                        
                        <p class="precio"><span class="u-pull-right ">$2.6</span></p>
                        <a href="#" class="u-full-width button-primary button input agregar-carrito" data-id="6">Agregar Al Carrito</a>
                    </div>
                </div> <!--.card-->
            </div>
        </div> <!--.row-->
    </div>

    
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Registro de Venta</h2>
            <div class="modal-body">
                <div class="left-side">
                    <table class="selected-products">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                            </tr>
                        </thead>
                        <tbody id="productos-seleccionados">
                            <!-- Lista de productos seleccionados -->
                        </tbody>
                    </table>
                </div>
                <div class="right-side">
                    <form id="registro-cliente">
                        <button type="submit" class="button-primary">Registrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="js/carro.js"></script>
    <script src="js/modal.js"></script>
</body>

<x-footer></x-footer>

</html>
