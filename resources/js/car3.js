// Función para generar un valor aleatorio entre -100 y 100 sin decimales
function generateRandomValue() {
    return Math.floor(Math.random() * 201) - 100; // Genera un valor entero entre -100 y 100
}

// Función para cambiar el valor y el color de fondo
function updatePercentage() {
    // Generar un valor aleatorio
    const randomValue = generateRandomValue();

    // Obtener el contenedor de .value3 y el contenedor de .card
    const value3Element = document.querySelector('.card:nth-child(3) .value3');
    const cardElement = document.querySelector('.card:nth-child(3)');

    // Actualizar el valor
    value3Element.textContent = `${randomValue}%`;

    // Cambiar el color de fondo de la tarjeta
    if (randomValue < 0) {
        cardElement.style.background = 'linear-gradient(90deg,rgb(216, 0, 0), #ff6347)'; // Rojo para negativo
    } else {
        cardElement.style.background = 'linear-gradient(90deg, #3c8c4a, #4ab86e)'; // Verde para positivo
    }
}

// Actualizar el valor cada 5 segundos
setInterval(updatePercentage, 5000);
