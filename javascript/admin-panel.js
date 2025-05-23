
  const addCategoryForm = document.querySelector("#add-category");
    addCategoryForm.addEventListener('submit', async function (e) {
      e.preventDefault();

      const messageDiv = document.querySelector(".message");

      const newCategory = addCategoryForm.querySelector('input[name="category"]').value.trim().toLowerCase();

      if (!newCategory) return;

      const existingCategories = Array.from(document.querySelectorAll('table tr td:nth-child(2)'))
    .map(td => td.textContent.trim().toLowerCase());

      if (existingCategories.includes(newCategory)) {
    messageDiv.textContent = "This category already exists!";;
    messageDiv.style.color = "red";
    messageDiv.style.backgroundColor = "#ffeaea";
    return;
  }


      const formData = new FormData(addCategoryForm);
      formData.append('add_category', '1');
      const response = await fetch("/api/admin-actions.php", {
        method: 'POST',
        body: formData
      });

    const result = await response.json();

    if (result.success) {
    messageDiv.textContent = result.message;
    messageDiv.style.color = "green";
    messageDiv.style.backgroundColor = "#e6ffed"; 
    addCategoryForm.reset();
    setTimeout(() => window.location.reload(), 1000);
  } else {
    messageDiv.textContent = result.error || "Error adding category.";
    messageDiv.style.color = "red";
  }
    });

  document.querySelectorAll('form button[name="delete_category"]').forEach(btn => {
    btn.form.addEventListener('submit', async function (e) {
      e.preventDefault();

      const formData = new FormData(btn.form);
      formData.append('delete_category', '1');
      const response = await fetch( "/api/admin-actions.php", {
        method: 'POST',
        body: formData
      });
        
      const result = await response.json();

      if (result.success) {
      const row = btn.closest('tr');
      if (row) row.remove();
    } 
    });
  });

  document.querySelectorAll('form button[name="make_admin"]').forEach(btn => {
  btn.form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const messageDiv = document.querySelector(".message");
    const formData = new FormData(btn.form);
    formData.append('make_admin', '1');
    const response = await fetch("/api/admin-actions.php", {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.success) {
       btn.outerHTML = '<span>Is Admin</span>';
    }
  });
});

document.querySelectorAll('form button[name="delete_user"]').forEach(btn => {
  btn.form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const messageDiv = document.querySelector(".message");
    const formData = new FormData(btn.form);
    formData.append('delete_user', '1');
    const response = await fetch("/api/admin-actions.php", {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.success) {
      const row = btn.closest('tr');
      if (row) row.remove();
    }
  });
});

document.querySelectorAll('form button[name="delete_service"]').forEach(btn => {
  btn.form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const messageDiv = document.querySelector(".message");
    const formData = new FormData(btn.form);
    formData.append('delete_service', '1');
    const response = await fetch("/api/admin-actions.php", {
      method: 'POST',
      body: formData
    });

    const result = await response.json();


    if (result.success) {
      const row = btn.closest('tr');
      if (row) row.remove();
    } 
  });
});

// Adicionar linguagem
const addLanguageForm = document.querySelector("#add-language");
if (addLanguageForm) {
  addLanguageForm.addEventListener('submit', async function (e) {
    e.preventDefault();

    const messageDiv = addLanguageForm.nextElementSibling;
    const newLanguage = addLanguageForm.querySelector('input[name="language"]').value.trim().toLowerCase();

    if (!newLanguage) return;

    const existingLanguages = Array.from(document.querySelectorAll('table tr td:nth-child(2)'))
      .map(td => td.textContent.trim().toLowerCase());

    if (existingLanguages.includes(newLanguage)) {
      messageDiv.textContent = "This language already exists!";
        messageDiv.style.backgroundColor = "#ffeaea";
      messageDiv.style.color = "red";
      return;
    }

    const formData = new FormData(addLanguageForm);
    formData.append('add_language', '1');
    const response = await fetch("/api/admin-actions.php", {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.success) {
      messageDiv.textContent = result.message;
      messageDiv.style.backgroundColor = "#e6ffed"; 
      messageDiv.style.color = "green";
      addLanguageForm.reset();
      setTimeout(() => window.location.reload(), 1000);
    } else {
      messageDiv.textContent = result.error || "Error adding language.";
      messageDiv.style.backgroundColor = "#ffeaea";
      messageDiv.style.color = "red";
    }
  });
}

document.querySelectorAll('form button[name="delete_language"]').forEach(btn => {
  btn.form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const messageDiv = document.querySelector(".message");
    const formData = new FormData(btn.form);
    formData.append('delete_language', '1');
    const response = await fetch("/api/admin-actions.php", {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.success) {
      const row = btn.closest('tr');
      if (row) row.remove();
    }
  });
});

const userSearch = document.getElementById('search-users');
if (userSearch) {
  userSearch.addEventListener('input', function () {
    const filter = userSearch.value.toLowerCase();
    document.querySelectorAll('.panel table').forEach(table => {
      if (table.previousElementSibling === userSearch) {
        Array.from(table.tBodies[0].rows).forEach(row => {
          const text = row.textContent.toLowerCase();
          row.style.display = text.includes(filter) ? '' : 'none';
        });
      }
    });
  });
}

const serviceSearch = document.getElementById('search-services');
if (serviceSearch) {
  serviceSearch.addEventListener('input', function () {
    const filter = serviceSearch.value.toLowerCase();
    document.querySelectorAll('.panel table').forEach(table => {
      if (table.previousElementSibling === serviceSearch) {
        Array.from(table.tBodies[0].rows).forEach(row => {
          const text = row.textContent.toLowerCase();
          row.style.display = text.includes(filter) ? '' : 'none';
        });
      }
    });
  });
}