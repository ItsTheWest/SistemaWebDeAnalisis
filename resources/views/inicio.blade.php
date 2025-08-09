
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @vite('resources/css/inicio2.css')
  
  
  <title>Inicio</title>
 
</head>
<x-menu></x-menu>
<x-header></x-header>
<body>
<br>
<div class="container">
        
        <div class="content">
        
            <div class="cards">
                <div class="card">
                    <div class="box">
                        <h1>100</h1>
                        <h3>Ventas Diarias</h3>
                    </div>
                    <div class="icon-case">
                        <img src="/imgestadistica/Venta.png" alt="">
                    </div>
                </div>
                <div class="card">
                    <div class="box">
                        <h1>764</h1>
                        <h3>Ventas<br> Semanales</h3>
                    </div>
                    <div class="icon-case">
                        <img src="/imgestadistica/semanal.png" alt="">
                    </div>
                </div>
                <div class="card">
                    <div class="box">
                        <h1>350000$</h1>
                        <h3>Ingresos</h3>
                    </div>
                    <div class="icon-case">
                        <img src="/imgestadistica/income.png" alt="">
                    </div>
                </div>
                <div class="card">
                    <div class="box">
                        <h1>100000$</h1>
                        <h3>Ganancias</h3>
                    </div>
                    <div class="icon-case">
                        <img src="/imgestadistica/ganancia.png" alt="">
                    </div>
                </div>
               
            </div>
            <div class="content-2">
                <div class="recent-payments">
                    <div class="title">
                        <h2>Ventas Recientes</h2>
                      
                    </div>
                    <table>
                        <tr>
                          
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Precio total</th>
                            <th>Forma de pago</th>
                            <th>Opcion</th>
                        </tr>
                        <tr class="cambio">
                         
                            <td>01/01/2024</td>
                            <td>2:00</td>
                            <td>$12</td>
                            <td>Efectivo</td>
                            <td>
                            <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                               <p>Ver detalles</p>
                            </label>
                            </td>
                        </tr>
                        <tr class="cambio">
                        
                            <td>01/01/2024</td>
                            <td>1:50</td>
                            <td>$1</td>
                            <td>Tarjeta</td>
                            <td>
                            <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                               <p>Ver detalles</p>
                            </label>
                            </td>
                        </tr>
                        <tr class="cambio">
                         
                            <td>01/01/2024</td>
                            <td>1:40</td>
                            <td>$2</td>
                            <td>Efectivo</td>
                            <td>
                            <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                               <p>Ver detalles</p>
                            </label>
                            </td>
                        </tr>
                        <tr class="cambio">
                         
                            <td>01/01/2024</td>
                            <td>1:30</td>
                            <td>$20</td>
                            <td>Tarjeta</td>
                            <td>
                            <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                               <p>Ver detalles</p>
                            </label>
                            </td>
                        </tr>
                        <tr class="cambio">
                         
                            <td>01/01/2024</td>
                            <td>1:20</td>
                            <td>$3</td>
                            <td>Efectivo</td>
                            <td>
                            <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                               <p>Ver detalles</p>
                            </label>
                            </td>
                        </tr>
                        <tr class="cambio">
                         
                            <td>01/01/2024</td>
                            <td>1:10</td>
                            <td>$50</td>
                            <td>Tarjeta</td>
                            <td>
                            <label for="btn-modal" class="boton-modal">
                            <i class="fa-solid fa-eye"></i>
                               <p>Ver detalles</p>
                            </label>
                            </td>
                        </tr>
                       
                    </table>
                </div>
            
                <div class="new-students">
                  
                <img class="imgs"src="images/imginicio21.png" alt="background image">
                </div>
            
        </div>
 

    </div>

</div>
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
<x-footer></x-footer>
</html>
