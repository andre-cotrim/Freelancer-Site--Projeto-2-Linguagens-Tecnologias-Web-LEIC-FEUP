document.querySelectorAll('.delete-service-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Are you sure you want to delete this service?')) return;
        const serviceId = this.dataset.serviceId;
        fetch('../api/delete-service.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: serviceId, csrf_token: document.getElementById('csrf-token')?.value || '' }),
            credentials: 'same-origin'
        })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const article = document.getElementById('available-service-' + serviceId);
                    if (article) article.remove();
                } else {
                    alert(data.message || 'Failed to delete service.');
                }
            })
            .catch(() => alert('Network error. Please try again.'));
    });
});