// Obtener referencias a los elementos HTML
const carrito = document.querySelector('#carrito');
const listaCursos = document.querySelector('#lista-cursos');
const contenedorCarrito = document.querySelector('#lista-carrito tbody');
const vaciarCarritoBtn = document.querySelector('#vaciar-carrito');
const modal = document.getElementById("modal");
const btn = document.getElementById("abrir-modal");
const span = document.getElementsByClassName("close")[0]; // El botón para cerrar el modal
let articulosCarrito = [];
let mensajeEnPantalla = false; // Control para un solo mensaje

// Crear botón "Registrar Venta" dinámicamente
const registrarVentaBtn = document.createElement('button');
registrarVentaBtn.id = 'registrar-venta';
registrarVentaBtn.classList.add('btn-venta');
registrarVentaBtn.textContent = 'Confirmar';
registrarVentaBtn.style.width = '100%'; // Ocupa todo el ancho disponible

// Agregar el botón al carrito
carrito.appendChild(registrarVentaBtn);

// Listener para abrir el carrito cuando se haga clic en el ícono
const iconoCarro = document.querySelector('#icono-carro');
iconoCarro.addEventListener('click', function () {
    if (carrito.style.display === 'none' || carrito.style.display === '') {
        carrito.style.display = 'block'; // Mostrar carrito
    } else {
        carrito.style.display = 'none'; // Ocultar carrito
    }
});

// Listeners
cargarEventListeners();

function cargarEventListeners() {
    listaCursos.addEventListener('click', agregarCurso);

    carrito.addEventListener("click", manejarAccionesCarrito);

    document.addEventListener('DOMContentLoaded', () => {
        // Limpiar el carrito y el localStorage al cargar la página
        articulosCarrito = [];
        localStorage.removeItem("carrito"); // Eliminar el carrito del localStorage
        carritoHTML(); // Actualizar la vista del carrito
    });

    vaciarCarritoBtn.addEventListener("click", () => {
        if (articulosCarrito.length === 0) {
            mostrarMensajeConCooldown("El carrito ya está vacío.", "error");
            return;
        }
        articulosCarrito = [];
        limpiarHTML();
        mostrarMensajeConCooldown("Carrito vaciado con éxito.", "success");
    });

    registrarVentaBtn.addEventListener("click", () => {
        if (articulosCarrito.length === 0) {
            mostrarMensajeConCooldown("No puedes registrar una compra con el carrito vacío.", "error");
            return;
        }
        mostrarModal(); // Mostrar el modal sin importar la URL
    });

    span.onclick = function () {
        modal.style.display = "none";
    };

    window.onclick = function (event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    };
}

// Función para mostrar mensajes con cooldown global
function mostrarMensajeConCooldown(mensaje, tipo) {
    if (mensajeEnPantalla) return;

    mensajeEnPantalla = true;

    const divMensaje = document.createElement('div');
    divMensaje.textContent = mensaje;
    divMensaje.classList.add('mensaje', tipo);
    carrito.appendChild(divMensaje);

    setTimeout(() => {
        divMensaje.remove();
        mensajeEnPantalla = false;
    }, 1500);
}

function agregarCurso(e) {
    e.preventDefault();
    if (e.target.classList.contains('agregar-carrito')) {
        const curso = e.target.parentElement.parentElement;
        leerDatosCurso(curso);
        productoAgregado(curso);
    }
}

function productoAgregado(curso) {
    if (curso.querySelector('.alerta')) return;

    const alert = document.createElement("h4");
    alert.style.cssText = "background-color: red ; color: white; text-align: center; border-radius:5px; font-size:15px";
    alert.style.margin = "5px 20px";
    alert.textContent = 'Añadido al carrito';
    alert.classList.add('alerta');
    curso.appendChild(alert);

    setTimeout(() => {
        alert.remove();
    }, 2000);
}

function manejarAccionesCarrito(e) {
    if (e.target.classList.contains('borrar-curso')) {
        const cursoId = e.target.getAttribute("data-id");
        articulosCarrito = articulosCarrito.filter(curso => curso.id !== cursoId);
        carritoHTML();
    }

    if (e.target.classList.contains('sumar')) {
        const cursoId = e.target.getAttribute("data-id");
        articulosCarrito = articulosCarrito.map(curso => {
            if (curso.id === cursoId) {
                curso.cantidad++;
            }
            return curso;
        });
        carritoHTML();
    }

    if (e.target.classList.contains('restar')) {
        const cursoId = e.target.getAttribute("data-id");
        articulosCarrito = articulosCarrito.map(curso => {
            if (curso.id === cursoId && curso.cantidad > 1) {
                curso.cantidad--;
            } else {
                mostrarMensajeConCooldown("La cantidad no puede ser menor a 1.", "error");
            }
            return curso;
        });
        carritoHTML();
    }
}

function registrarVenta() {
    mostrarMensajeConCooldown("Operación realizada con éxito.", "success");
    articulosCarrito = [];
    carritoHTML();
}

function leerDatosCurso(curso) {
    const infoCurso = {
        imagen: curso.querySelector('img').src,
        titulo: curso.querySelector('h4').textContent,
        precio: curso.querySelector('.precio span').textContent,
        id: curso.querySelector('a').getAttribute('data-id'),
        cantidad: 1
    };

    const existe = articulosCarrito.some(curso => curso.id === infoCurso.id);
    if (existe) {
        articulosCarrito = articulosCarrito.map(curso => {
            if (curso.id === infoCurso.id) {
                curso.cantidad++;
            }
            return curso;
        });
    } else {
        articulosCarrito.push(infoCurso);
    }

    carritoHTML();
}

function carritoHTML() {
    limpiarHTML();

    articulosCarrito.forEach(curso => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><img src="${curso.imagen}" width=100></td>
            <td>${curso.titulo}</td>
            <td>${curso.precio}</td>
            <td>
                <button class="sumar" data-id="${curso.id}">+</button>
                ${curso.cantidad}
                <button class="restar" data-id="${curso.id}">-</button>
            </td>
            <td>
                <a href="#" class="borrar-curso" data-id="${curso.id}">X</a>
            </td>
        `;
        contenedorCarrito.appendChild(row);
    });
    sincronizarStorage();
}

function sincronizarStorage() {
    localStorage.setItem("carrito", JSON.stringify(articulosCarrito));
}

function limpiarHTML() {
    while (contenedorCarrito.firstChild) {
        contenedorCarrito.removeChild(contenedorCarrito.firstChild);
    }
}


                    // Mostrar modal con los productos seleccionados


function mostrarModal() {
    const productosSeleccionados = document.getElementById("productos-seleccionados");
    productosSeleccionados.innerHTML = '';

    articulosCarrito.forEach(producto => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${producto.titulo}</td>
            <td>${producto.cantidad}</td>
            <td>${producto.precio}</td>
        `;
        productosSeleccionados.appendChild(row);
    });
    span.onclick = function () {
        modal.style.display = "none"; // Cierra el modal al hacer clic en el botón de cerrar
    };
    
    window.onclick = function (event) {
        if (event.target == modal) {
            modal.style.display = "none"; // Cierra el modal si se hace clic fuera de él
        }
    };

    modal.style.display = "block";
}