document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('editServiceForm');

    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            // Get selected languages from the UI
            const selectedLanguages = Array.from(
                document.querySelectorAll('#selected_languages_list li[data-id]')
            ).map(li => parseInt(li.dataset.id));

            // Create form data
            const formData = new FormData(form);
            formData.append('service_id', form.dataset.serviceId);
            formData.append('selected_languages', JSON.stringify(selectedLanguages));
            formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');

            try {
                const response = await fetch('../api/update-service.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    window.location.href = result.redirect;
                } else {
                    alert(result.message); // Replace with better error display
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            }
        });
    }
});

document.getElementById('servicePhotoInput').addEventListener('change', function () {
    const fileInput = this;
    const formData = new FormData();
    const serviceId = document.getElementById('editServiceForm').dataset.serviceId;

    if (fileInput.files.length === 0) return;

    formData.append('service_image', fileInput.files[0]);
    formData.append('service_id', serviceId);  // make sure your PHP endpoint expects this
    formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');

    fetch('../api/update-service-picture.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin' // send cookies/session
    })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('servicePhotoPreview').src = data.imagePath;
            } else {
                alert('Upload failed: ' + data.message);
            }
        })
        .catch(error => {
            alert('Upload error: ' + error.message);
        });
});

document.getElementById('deleteServicePhotoBtn').addEventListener('click', function () {
    const serviceId = document.getElementById('editServiceForm').dataset.serviceId;

    const formData = new FormData();
    formData.append('service_id', serviceId);
    // Do not include the image file -> deletion is triggered
    formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');

    fetch('../api/update-service-picture.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin' // send cookies/session
    })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('servicePhotoPreview').src = data.imagePath;
            } else {
                alert('Delete failed: ' + data.message);
            }
        })
        .catch(error => {
            alert('Delete error: ' + error.message);
        });
});
