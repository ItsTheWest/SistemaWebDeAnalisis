const ctx = document.getElementById('graficoVentas').getContext('2d');

const graficoVentas = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'], // Ahora los intervalos son por días
        datasets: [{
            label: 'Ventas ',
            data: [50, 70, 40, 90, 60, 100, 80], // Datos de ventas ajustados a días
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.2)',
            fill: true,
            borderWidth: 3,
            tension: 0.4, // Hace la línea más curva
            pointRadius: 5, // Tamaño de los puntos
            pointBackgroundColor: '#007bff',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                ticks: {
                    font: {
                        size: 16 // Aumenta tamaño de letra en eje X
                    }
                }
            },
            y: {
                ticks: {
                    font: {
                        size: 16 // Aumenta tamaño de letra en eje Y
                    },
                    beginAtZero: true
                }
            }
        },
        plugins: {
            legend: {
                labels: {
                    font: {
                        size: 16 // Aumenta el tamaño del texto de la leyenda
                    }
                }
            }
        }
    }
});