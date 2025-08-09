// Datos de ejemplo
const sales = [
    { id: 1, fecha: "Tarjeta",  precio: "$10", producto: "2024-01-01" },
    { id: 2, producto: "2024-01-01",  precio: "$20", fecha: "Efectivo" },
    { id: 3, producto: "Producto C",  precio: "$15", fecha: "2024-03-01" },
    { id: 4, producto: "Producto D",  precio: "$30", fecha: "2024-04-01" },
  ];
  
  let currentPage = 1;
  const itemsPerPage = 2;
  
  // Renderizar datos
  function renderTable(data) {
    const tbody = document.getElementById("sales-data");
    tbody.innerHTML = "";
    data.forEach(sale => {
      const row = `
        <tr>
          <td>${sale.id}</td>
          <td>${sale.producto}</td>
          <td>${sale.precio}</td>
          <td>${sale.fecha}</td>
        </tr>
      `;
      tbody.innerHTML += row;
    });
  }
  
  // Filtrar datos
  document.getElementById("apply-filters").addEventListener("click", () => {
    const textFilter = document.getElementById("filter-text").value.toLowerCase();
    const idFilter = document.getElementById("filter-id").value;
    const productFilter = document.getElementById("filter-product").value;
    const categoryFilter = document.getElementById("filter-category").value;
    const priceFilter = document.getElementById("filter-price").value;
    const dateFilter = document.getElementById("filter-date").value;
  
    const filteredData = sales.filter(sale => {
      return (
        (idFilter === "all" || sale.id.toString() === idFilter) &&
        (productFilter === "all" || sale.producto === productFilter) &&
        (priceFilter === "all" || sale.precio === `$${priceFilter}`) &&
        (dateFilter === "all" || sale.fecha === dateFilter) &&
        (!textFilter || sale.producto.toLowerCase().includes(textFilter))
      );
    });
  
    renderTable(filteredData.slice(0, itemsPerPage));
  });
  
  // Paginación
  document.querySelectorAll(".page-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      const page = Number(btn.dataset.page);
      currentPage = page;
      const start = (page - 1) * itemsPerPage;
      const end = start + itemsPerPage;
      renderTable(sales.slice(start, end));
    });
  });
  
  // Inicializar
  renderTable(sales.slice(0, itemsPerPage));
  