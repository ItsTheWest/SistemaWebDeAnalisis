function changeMap(location) {
    document.getElementById('googleMap').src = location;
  }
  
  const ctx = document.getElementById('myPieChart').getContext('2d');
  const myPieChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Categoría 1', 'Categoría 2', 'Categoría 3', 'Categoría 4', 'Categoría 5'],
        datasets: [{
            label: 'Estadísticas',
            data: [30, 40, 10, 5, 15],
            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#A2EE45', '#fc4503']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                labels: {
                    font: {
                        size: 20  /* Aumenta el tamaño de la letra aquí */
                      }
                  }
              }
          },
          animation: {
              animateScale: true,
              animateRotate: true
          }
      }
  });
  