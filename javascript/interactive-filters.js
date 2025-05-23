document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.querySelector('.filter-toggle-button');
  const container = document.querySelector('.filters-container');
  const resetBtn = document.querySelector('.reset-filters');
  const filterForm = document.querySelector('.filter-form');
  const header = document.querySelector('.main-header');

  // Toggle the entire filter panel
  toggleBtn.addEventListener('click', () => {
    container.style.display = container.style.display === 'block' ? 'none' : 'block';
  });

  // Attach click events to each filter dropdown button inside its wrapper
  document.querySelectorAll('.filter-wrapper').forEach(wrapper => {
    const button = wrapper.querySelector('.filter-dropdown-btn');
    const panel = wrapper.querySelector('.filter-options');

    button.addEventListener('click', () => {
      // Close all other panels except this one
      document.querySelectorAll('.filter-options').forEach(p => {
        if (p !== panel) p.style.display = 'none';
      });
      // Toggle this panel
      panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
    });
  });

  // Handle click outside header with priority: dropdowns > filters
  document.addEventListener('click', (event) => {
    const isInsideHeader = header.contains(event.target);
    const isInsideDropdown = event.target.closest('.filter-options') || event.target.closest('.filter-dropdown-btn');

    const anyDropdownOpen = Array.from(document.querySelectorAll('.filter-options'))
      .some(panel => panel.style.display === 'block');

    if (!isInsideHeader) {
      if (anyDropdownOpen) {
        // Close dropdowns if any are open
        document.querySelectorAll('.filter-options').forEach(p => p.style.display = 'none');
      } else if (container.style.display === 'block') {
        // No dropdowns open, close filters panel
        container.style.display = 'none';
      }
    } else if (!isInsideDropdown) {
      // Clicked inside header but outside dropdown: close dropdowns
      document.querySelectorAll('.filter-options').forEach(p => p.style.display = 'none');
    }
  });

  // Reset filters form when clicking Reset button
  resetBtn.addEventListener('click', () => {
    filterForm.reset();

    // Also uncheck checkboxes/radio manually to be safe:
    document.querySelectorAll('.filter-form input[type=checkbox], .filter-form input[type=radio]').forEach(input => {
      input.checked = false;
    });
  });
});
