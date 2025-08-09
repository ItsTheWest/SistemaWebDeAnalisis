<x-menu></x-menu>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial</title>
    <link rel="stylesheet" href="historial.css">
   
    @vite('resources/css/historial.css')
 
</head>
<body>
<x-header></x-header>
<div class="titulo">
<h1>VENTAS - HISTORIAL</h1>
<p>Transformando Oportunidades en Ventas</p>
</div>

<div class="container">
  <br>
    <div class="search-bar">
        <input type="text" placeholder="Buscar...">
        <button>
        <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                <th>ID</th>
              <th>Fecha</th>
              <th>Precio Total</th>
              <th>Forma de pago</th>
              <th>Opción</th>
                </tr>
            </thead>
            <tbody>
                <tr>
               <td>5</td>
              <td>2024-05-01</td>
              <td>$50</td>
              <td>Efectivo</td>
            
                    <td>
                        <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                            <p>Ver detalles</p>
                        </label>
                    </td>
                </tr>
                <tr>
                                  <td>5</td>
              <td>2024-05-01</td>
              <td>$50</td>
              <td>Efectivo</td>
                    <td>
                        <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                            <p>Ver detalles</p>
                        </label>
                    </td>
                </tr>
                <tr>
                                  <td>5</td>
              <td>2024-05-01</td>
              <td>$50</td>
              <td>Efectivo</td>
                    <td>
                        <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                            <p>Ver detalles</p>
                        </label>
                    </td>
                </tr>
                <tr>
                                  <td>5</td>
              <td>2024-05-01</td>
              <td>$50</td>
              <td>Efectivo</td>
                    <td>
                        <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                            <p>Ver detalles</p>
                        </label>
                    </td>
                </tr>
                <tr>
                                 <td>5</td>
              <td>2024-05-01</td>
              <td>$50</td>
              <td>Efectivo</td>
                    <td>
                        <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                            <p>Ver detalles</p>
                        </label>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Checkbox para controlar la apertura del modal -->
<input type="checkbox" id="btn-modal">

<!-- Contenedor del Modal -->
<div class="container-modal">
    <div class="content-modal">
    <div class="modal-header">
               <p>Detalles de Venta</p>
                <label for="btn-modal" class="close-button">✖</label>
            </div>
            <table class="modal-table">
        <thead>
            <tr>
                <th>Cantidad</th>
                <th>Producto</th>
                <th>Proveedor</th>
                <th>Categoría</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Producto A</td>
                <td>Proveedor X</td>
                <td>Categoría 1</td>
                <td>$10</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>Proveedor Y</td>
                <td>Categoría 2</td>
                <td>$20</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>Proveedor Y</td>
                <td>Categoría 2</td>
                <td>$20</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>Proveedor Y</td>
                <td>Categoría 2</td>
                <td>$20</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>Proveedor Y</td>
                <td>Categoría 2</td>
                <td>$20</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>Proveedor Y</td>
                <td>Categoría 2</td>
                <td>$20</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>Proveedor Y</td>
                <td>Categoría 2</td>
                <td>$20</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>Proveedor Y</td>
                <td>Categoría 2</td>
                <td>$20</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>Proveedor Y</td>
                <td>Categoría 2</td>
                <td>$20</td>
            </tr>
            <!-- Agrega más filas según sea necesario -->
            <tr>
                <td colspan="4" class="total-label">Total</td>
                <td class="total-price">$30</td>
            </tr>
        </tbody>
    </table>
        <!-- Botón para cerrar el modal -->
    
       
    </div>
    <!-- Cerrar modal haciendo clic fuera -->
    <label for="btn-modal" class="cerrar-modal"></label>

</div>

  
</body>
<br>
<br>
<br>



<x-footer></x-footer>
</html>
