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
        @vite('resources/css/proveedores.css')
        @vite('resources/js/carri.js')
        <title>Orden de Compra</title>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
       
    </head>
    
    <body>
  
    <x-header></x-header>
    <br>
    <br>
        <div class="imagen-con-texto">
        <img src="/imgCarrito/hero.jpg" alt="background image" class="hero" >
       <div class="texto">
       ORDEN DE COMPRA<br>
       </div>
       <div class="subtexto">
       <p>Todo lo que buscas, en un solo lugar</p>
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
    <h1 id="encabezado" class="encabezado" style="font-size:60px">PROVEEDORES</h1>
<div class="container-prove">
    <a href="/urlProveedor1">
    <div class="card-prove green"> 
      <h2>Proveedor 1</h2>
      <p>Vegetales</p>
    </div>
   </a>
   <a href="/urlProveedor2">
    <div class="card-prove blue">
      <h2>Proveedor 2</h2>
      <p>Limpieza</p>
    </div>
   </a>
   <a href="/urlProveedor3">
    <div class="card-prove orange">
      <h2>Proveedor 3</h2>
      <p>Fruta</p>
    </div>
    </a>
    <a href="/urlProveedor4">
    <div class="card-prove yellow">
      <h2>Proveedor 4</h2>
      <p>Ferretería</p>
    </div>
    </a>
    <a href="/urlProveedor5">
    <div class="card-prove gray">
      <h2>Proveedor 5</h2>
      <p>Dispositivos</p>
    </div>
    </a>
    <a href="/urlProveedor6">
    <div class="card-prove dark-gray">
      <h2>Proveedor 6</h2>
      <p>Bebidas</p>
    </div>
    </a>
  </div>
  <br>
        <script src="js/carri.js"></script>
    </body>
    
   
    <x-footer></x-footer>

</html>