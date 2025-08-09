const ctx = document.getElementById('barChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Producto A', 'Producto B', 'Producto C', 'Producto D', 'Producto E', 'Producto F'],
        datasets: [{
            label: 'Ganancia ($)',
            data: [1200, 1900, 3000, 2500, 3200, 2800],
            backgroundColor: ['#FF5733', '#33FF57', '#3357FF', '#FF33A1', '#FFC300', '#A133FF'],
            borderColor: 'rgba(0, 0, 0, 0.1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        size: 14
                    }
                }
            },
            x: {
                ticks: {
                    font: {
                        size: 14
                    }
                }
            }
        },
        plugins: {
            legend: { // Agrega esta sección para configurar la leyenda
                labels: {
                    font: {
                        size: 15 // Aumenta el tamaño de la fuente del label de la leyenda
                    }
                }
            },
            tooltip: {
                callbacks: {
                    title: function(context) {
                        const categorias = ['Electrónica', 'Hogar', 'Moda', 'Deportes', 'Salud', 'Juguetes'];
                        return context[0].label + ' (' + categorias[context[0].dataIndex] + ')';
                    }
                }
            }
        }
    }
});