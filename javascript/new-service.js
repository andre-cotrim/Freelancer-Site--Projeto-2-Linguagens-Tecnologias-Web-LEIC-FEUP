document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('newServiceForm');

    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const src = document.getElementById('servicePhotoPreview').src;
            const match = src.match(/\/uploads\/[^\/]+\.(png|jpg|jpeg|gif|webp|bmp|svg)/i);
            let uploadPath = match ? match[0] : '';
            uploadPath = '..' + uploadPath;

            // Get selected languages from the UI
            const selectedLanguages = Array.from(
                document.querySelectorAll('#selected_languages_list li[data-id]')
            ).map(li => parseInt(li.dataset.id));

            // Create form data
            const formData = new FormData(form);
            formData.append('selected_languages', JSON.stringify(selectedLanguages));
            formData.append('image', uploadPath);
            formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');

            try {
                const response = await fetch('../api/add-service.php', {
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

    if (fileInput.files.length === 0) return;

    formData.append('service_image', fileInput.files[0]);
    const src = document.getElementById('servicePhotoPreview').src;
    const match = src.match(/\/uploads\/[^\/]+\.(png|jpg|jpeg|gif|webp|bmp|svg)/i);
    let uploadPath = match ? match[0] : '';
    uploadPath = '..' + uploadPath;
    formData.append('current_image', uploadPath);
    formData.append('csrf_token' , document.getElementById('csrf-token')?.value || '');


    fetch('../api/update-new-service-pic.php', {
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
    const formData = new FormData();

    const src = document.getElementById('servicePhotoPreview').src;
    const match = src.match(/\/uploads\/[^\/]+\.(png|jpg|jpeg|gif|webp|bmp|svg)/i);
    let uploadPath = match ? match[0] : '';
    uploadPath = '..' + uploadPath;
    formData.append('current_image', uploadPath);
    formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');

    fetch('../api/update-new-service-pic.php', {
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
            document.getElementById('servicePhotoInput').value = '';
        })
        .catch(error => {
            alert('Upload error: ' + error.message);
        });
});