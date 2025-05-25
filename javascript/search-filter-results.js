document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.querySelector('input[name="search"]');
  const servicesSection = document.querySelector('#services-section');
  const paginationContainer = document.querySelector('#pagination-container');
  const filterForm = document.querySelector('#filter-form');
  const resetButton = document.querySelector('.reset-filters');

  if (!searchInput || !servicesSection || !filterForm) return;

  const orderInputs = document.querySelectorAll('input[name="orderBy"], input[name="orderDir"]');
  orderInputs.forEach(input => {
    input.addEventListener('change', fetchAndRenderServices);
  });

  function renderPagination(currentPage, totalPages) {
    if (!paginationContainer) return;
    paginationContainer.innerHTML = '';

    if (totalPages <= 1) return;

    const wrapper = document.createElement('div');
    wrapper.className = 'pagination';

    for (let i = 1; i <= totalPages; i++) {
      const button = document.createElement('button');
      button.textContent = i;
      button.className = i === currentPage ? 'active' : '';
      button.addEventListener('click', () => fetchAndRenderServices(i));
      wrapper.appendChild(button);
    }

    paginationContainer.appendChild(wrapper);
  }

  async function fetchAndRenderServices(page = 1) {
    const formData = new FormData(filterForm);
    const search = searchInput.value.trim();
    if (search) formData.append('search', search);

    formData.append('page', page); // explicitly pass page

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

        // Top image link
        const topLink = document.createElement('a');
        topLink.href = `../../pages/service.php?id=${service.id}`;
        topLink.className = 'service-link';

        const serviceImg = document.createElement('img');
        serviceImg.src = service.imagePath || '../uploads/default_service_pic.jpg';
        serviceImg.alt = 'Image for ' + service.description;
        serviceImg.className = 'service-image';

        topLink.appendChild(serviceImg);
        article.appendChild(topLink);

        // Profile section
        const profileRow = document.createElement('div');
        profileRow.className = 'profile-row';

        const profileLink = document.createElement('a');
        profileLink.href = '../pages/freelancerprofile.php?id=' + service.providerId;
        profileLink.className = 'user-profile';

        const profilePic = document.createElement('img');
        profilePic.src = service.providerProfilePic || '../uploads/default_profile_pic.jpg';
        profilePic.alt = 'Image for ' + service.providerBio;
        profilePic.className = 'profile-pic';

        const profileName = document.createElement('p');
        profileName.className = 'profile-name';
        profileName.innerHTML = `<strong>${service.providerName}</strong>`;

        profileLink.appendChild(profilePic);
        profileLink.appendChild(profileName);
        profileRow.appendChild(profileLink);
        article.appendChild(profileRow);

        // Description link
        const descLink = document.createElement('a');
        descLink.href = `../../pages/service.php?id=${service.id}`;
        descLink.className = 'service-link';

        const descPara = document.createElement('p');
        descPara.className = 'service-description';
        descPara.textContent = service.description;

        descLink.appendChild(descPara);
        article.appendChild(descLink);

        // Rating and Review Count
        const ratingValue = parseFloat(service.avgRating || 0);
        const reviewCount = parseInt(service.reviewCount || 0);

        const fullStars = Math.floor(ratingValue);
        const hasHalfStar = Math.round(ratingValue - fullStars);
        const emptyStars = 5 - fullStars - hasHalfStar;

        let stars = '';
        for (let i = 0; i < fullStars; i++) {
            stars += '★';
        }
        for (let i = 0; i < hasHalfStar; i++) {
            stars += '⯪';
        }
        for (let i = 0; i < emptyStars; i++) {
            stars += '☆';
        }

        const rating = document.createElement('p');
        rating.textContent = `${stars} ${ratingValue.toFixed(1)} (${reviewCount})`;
        article.appendChild(rating);


        // Price
        const price = document.createElement('p');
        price.innerHTML = `<strong>Price €${parseFloat(service.price).toFixed(2)}</strong>`;
        article.appendChild(price);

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

  // Change Page Button
  paginationContainer.addEventListener('click', function (e) {
    if (e.target.matches('button[data-page]')) {
      const page = parseInt(e.target.getAttribute('data-page'), 10);
      if (!isNaN(page)) {
        fetchAndRenderServices(page);
      }
    }
  });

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

        // Wait for reset to complete, then re-check defaults
        setTimeout(() => {
          const defaultOrderBy = document.querySelector('input[name="orderBy"][value="relevancy"]');
          const defaultOrderDir = document.querySelector('input[name="orderDir"][value="desc"]');
          if (defaultOrderBy) defaultOrderBy.checked = true;
          if (defaultOrderDir) defaultOrderDir.checked = true;

          fetchAndRenderServices();
        }, 0);
      }
    });
  }
});
