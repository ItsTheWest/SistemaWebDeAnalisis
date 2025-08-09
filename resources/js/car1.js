        // Función para generar un número aleatorio
        function generarValorAleatorio() {
            return Math.floor(Math.random() * 5000) + 1000; // Genera un número aleatorio entre 1000 y 5999
        }

        // Función para actualizar el valor de la tarjeta
        function actualizarValor() {
            const valorElemento = document.querySelector('.value');
            
            // Añadimos una clase para desencadenar la transición
            valorElemento.classList.add('transitioning');
            
            // Esperamos a que termine la transición antes de cambiar el valor
            setTimeout(() => {
                valorElemento.textContent = generarValorAleatorio();
                valorElemento.classList.remove('transitioning'); // Quitamos la clase después de la transición
            }, 500); // 500ms para esperar que la transición se complete
        }

        // Actualizar el valor cada 5 segundos
        setInterval(actualizarValor, 5000);