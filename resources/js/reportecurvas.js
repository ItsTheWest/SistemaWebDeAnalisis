const ctx = document.getElementById('demandaChartcurva').getContext('2d');
const demandaChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio'],
        datasets: [
            {
                label: 'Categoría A',
                data: [30, 50, 40, 70, 60, 80],
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.2)',
                tension: 0.4,
                borderWidth: 2
            },
            {
                label: 'Categoría B',
                data: [20, 40, 35, 55, 50, 65],
                borderColor: '#e74c3c',
                backgroundColor: 'rgba(231, 76, 60, 0.2)',
                tension: 0.4,
                borderWidth: 2
            },
            {
                label: 'Categoría C',
                data: [15, 30, 28, 40, 38, 50],
                borderColor: '#2ecc71',
                backgroundColor: 'rgba(46, 204, 113, 0.2)',
                tension: 0.4,
                borderWidth: 2
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    font: {
                        size: 18 // Aumenta tamaño de la leyenda
                    }
                }
            }
        },
        scales: {
            x: {
                ticks: {
                    font: {
                        size: 16 // Aumenta tamaño de las etiquetas del eje X
                    }
                },
                grid: {
                    display: false
                }
            },
            y: {
                ticks: {
                    font: {
                        size: 16 // Aumenta tamaño de las etiquetas del eje Y
                    }
                },
                beginAtZero: true,
                grid: {
                    color: '#ddd'
                }
            }
        }
    }
});