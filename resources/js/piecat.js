// Datos para la gráfica
const dataValues = [10, 20, 15, 25, 10, 20];
const labels = ['Vegetales', 'Limpieza', 'Fruta ','Ferreteria', 'Dispositivos', 'Bebidas'];
const colors = ['#A8DADC', '#7CBE4D', '#FFC3A0', '#FFE156', '#6A4C93', '#F1A7B8'];

const ctx = document.getElementById('pieChart').getContext('2d');
const pieChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            label: 'Distribución de Categorías',
            data: dataValues, // Valores de las categorías
            backgroundColor: colors,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                display: false // Ocultamos la leyenda
            },
            tooltip: {
                callbacks: {
                    label: function(tooltipItem) {
                        return tooltipItem.label + ': ' + tooltipItem.raw + '%'; // Mostrar valor con el símbolo %
                    }
                }
            }
        }
    }
});

// Crear las barras horizontales con los porcentajes
const barsContainer = document.getElementById('barsContainer');

dataValues.forEach((value, index) => {
    // Crear el contenedor de la barra
    const barContainer = document.createElement('div');
    barContainer.classList.add('bar-container');

    // Crear la etiqueta encima de la barra
    const label = document.createElement('div');
    label.classList.add('label');
    label.textContent = labels[index];

    // Crear la barra de color
    const bar = document.createElement('div');
    bar.classList.add('bar');

    const barColor = document.createElement('span');
    barColor.classList.add('color-bar');  // Clase para la sub barra de color
    barColor.style.width = `${value}%`;
    barColor.style.backgroundColor = colors[index];
    barColor.textContent = `${value}%`; // Mostrar el porcentaje dentro de la barra

    // Añadir la etiqueta y barra al contenedor
    bar.appendChild(barColor);
    barContainer.appendChild(label);
    barContainer.appendChild(bar);
    barsContainer.appendChild(barContainer);
});
