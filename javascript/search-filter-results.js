document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.querySelector('input[name="search"]');
  const servicesSection = document.querySelector('#services-section');
  const paginationContainer = document.querySelector('#pagination-container');
  const filterForm = document.querySelector('#filter-form');
  const resetButton = document.querySelector('.reset-filters');

  if (!searchInput || !servicesSection || !filterForm) return;

  // 🔁 Attach listeners directly to order radio buttons
  const orderInputs = document.querySelectorAll('input[name="orderBy"], input[name="orderDir"]');
  orderInputs.forEach(input => {
    input.addEventListener('change', fetchAndRenderServices);
  });

  function renderPagination(currentPage, totalPages) {
    if (!paginationContainer) return;

    if (totalPages <= 1) {
      paginationContainer.innerHTML = '';
      return;
    }

    let html = '<div class="pagination">';
    for (let i = 1; i <= totalPages; i++) {
      html += `<a href="?page=${i}" class="${i === currentPage ? 'active' : ''}">${i}</a>`;
    }
    html += '</div>';
    paginationContainer.innerHTML = html;
  }

  async function fetchAndRenderServices() {
    const formData = new FormData(filterForm);
    const search = searchInput.value.trim();
    if (search) formData.append('search', search);

    const url = new URL('../api/get-services.php', window.location.origin);
    const params = new URLSearchParams();

    for (const [key, value] of formData.entries()) {
      params.append(key, value);
    }

    url.search = params.toString();

    try {
      const response = await fetch(url);
      const data = await response.json();
      const services = data.services || [];
      const totalPages = data.totalPages || 0;
      const currentPage = data.currentPage || 1;

      servicesSection.innerHTML = '';

      if (services.length === 0) {
        servicesSection.innerHTML = `
          <div class="no-results">
            <h3>No matching services found</h3>
            <p>Try different search terms or filters.</p>
          </div>
        `;
        renderPagination(1, 0);
        return;
      }

      for (const service of services) {
        const article = document.createElement('article');
        article.className = 'service-card';

        const link = document.createElement('a');
        link.href = `../../pages/service.php?id=${service.id}`;

        const figure = document.createElement('figure');

        const img = document.createElement('img');
        const isValidImage = service.imagePath && service.imagePath.trim().toLowerCase().endsWith('.jpg');
        img.src = isValidImage
          ? service.imagePath
          : '../uploads/default_service_pic.jpg';
        img.alt = 'Image for ' + service.description;

        const figcaption = document.createElement('figcaption');
        figcaption.innerHTML = `
          <h4>${service.description}</h4>
          <p><strong>Price:</strong> €${parseFloat(service.price).toFixed(2)}</p>
          <p><strong>Provider:</strong> ${service.providerName}</p>
        `;

        figure.appendChild(img);
        figure.appendChild(figcaption);
        link.appendChild(figure);
        article.appendChild(link);
        servicesSection.appendChild(article);
      }

      renderPagination(currentPage, totalPages);
    } catch (err) {
      console.error('Error fetching filtered services:', err);
    }
  }

  // Input search typing
  searchInput.addEventListener('input', fetchAndRenderServices);

  // Any filter change
  filterForm.addEventListener('change', fetchAndRenderServices);

  // Reset
  if (resetButton) {
    resetButton.addEventListener('click', function () {
      const urlParams = new URLSearchParams(window.location.search);
      const hasFilters =
        urlParams.has('category[]') || urlParams.has('language[]') || urlParams.has('orderBy') || urlParams.has('orderDir') || urlParams.has('search');

      if (hasFilters) {
        window.location.href = '../../pages/index.php';
      } else {
        filterForm.reset();
        searchInput.value = '';
        fetchAndRenderServices();
      }
    });
  }
});
