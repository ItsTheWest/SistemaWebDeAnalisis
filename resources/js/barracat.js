// Datos para el gráfico
const data = {
    labels: ['Vegetales', 'Limpieza', 'Fruta ','Ferreteria', 'Dispositivos', 'Bebidas'],
    datasets: [
        {
            label: 'Mañana',
            data: [10, 15, 20, 25, 30, 35, 40], // Ejemplo de datos
            backgroundColor: 'rgba(75, 192, 192, 0.5)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        },
        {
            label: 'Tarde',
            data: [20, 25, 15, 30, 35, 25, 20], // Ejemplo de datos
            backgroundColor: 'rgba(255, 159, 64, 0.5)',
            borderColor: 'rgba(255, 159, 64, 1)',
            borderWidth: 1
        },
        {
            label: 'Noche',
            data: [5, 10, 15, 10, 5, 10, 15], // Ejemplo de datos
            backgroundColor: 'rgba(153, 102, 255, 0.5)',
            borderColor: 'rgba(153, 102, 255, 1)',
            borderWidth: 1
        }
    ]
};

// Configuración del gráfico
const config = {
    type: 'bar',
    data: data,
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    font: {
                        size: 18,
                        color: 'black' // Aumenta el tamaño de la fuente de la leyenda
                    }
                }
            },
        },
        scales: {
            x: {
                stacked: false,
                ticks: {
                    font: {
                        size: 18,
                        color: 'black' // Aumenta el tamaño de la fuente de los ticks del eje X
                    }
                },
                
            },
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        size: 18,
                        color: 'black' // Aumenta el tamaño de la fuente de los ticks del eje Y
                    }
                },
              
            }
        }
    }
};

// Renderizar el gráfico
const ctx = document.getElementById('demandChart').getContext('2d');
new Chart(ctx, config);