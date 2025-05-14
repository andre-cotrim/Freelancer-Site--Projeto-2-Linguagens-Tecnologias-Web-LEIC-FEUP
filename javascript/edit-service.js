document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editServiceForm');
    
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Get selected languages from the UI
            const selectedLanguages = Array.from(
                document.querySelectorAll('#selected_languages_list li[data-id]')
            ).map(li => parseInt(li.dataset.id));
            
            // Create form data
            const formData = new FormData(form);
            formData.append('service_id', form.dataset.serviceId);
            formData.append('selected_languages', JSON.stringify(selectedLanguages));
            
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