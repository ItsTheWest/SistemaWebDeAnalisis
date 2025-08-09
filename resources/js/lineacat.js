const ctx = document.getElementById('myChart').getContext('2d');
const myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
        datasets: [
            {
                label: 'Vegetales',
                data: [12, 19, 3, 5, 2, 3, 15, 20, 25, 30, 35, 40],
                borderColor: 'rgba(255, 99, 132, 1)',
                backgroundColor: 'rgba(255, 99, 132, 0)',
                fill: false,
                tension: 0,
            },
            {
                label: 'Limpieza',
                data: [10, 15, 5, 90, 70, 60, 80, 50, 70, 20, 10, 20],
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0)',
                fill: false,
                tension: 0,
            },
            {
                label: 'Fruta',
                data: [5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 55, 60],
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0)',
                fill: false,
                tension: 0,
            },
            {
                label: 'Ferreteria',
                data: [20, 25, 30, 35, 40, 45, 50, 55, 60, 65, 70, 75],
                borderColor: 'rgba(153, 102, 255, 1)',
                backgroundColor: 'rgba(153, 102, 255, 0)',
                fill: false,
                tension: 0,
            },
            {
                label: 'Dispositivos',
                data: [30, 35, 40, 45, 50, 55, 60, 65, 70, 75, 80, 85],
                borderColor: 'rgba(255, 159, 64, 1)',
                backgroundColor: 'rgba(255, 159, 64, 0)',
                fill: false,
                tension: 0,
            },
            {
                label: 'Bebidas',
                data: [15, 20, 25, 30, 35, 40, 45, 50, 55, 60, 65, 70],
                borderColor: 'rgba(255, 206, 86, 1)',
                backgroundColor: 'rgba(255, 206, 86, 0)',
                fill: false,
                tension: 0,
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            x: {
                ticks: {
                    font: {
                        size: 16
                    }
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        size: 16
                    }
                }
            }
        },
        plugins: {
            legend: {
                labels: {
                    font: {
                        size: 16
                    }
                }
            }
        }
    }
});
