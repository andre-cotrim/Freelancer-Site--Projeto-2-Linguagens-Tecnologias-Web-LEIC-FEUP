function openPasswordModal() {
    document.getElementById('passwordModal').style.display = 'flex';
}
function closePasswordModal() {
    document.getElementById('passwordModal').style.display = 'none';
}

window.onclick = function (event) {
    const modal = document.getElementById('passwordModal');
    if (event.target === modal) {
        closePasswordModal();
    }
}

document.getElementById('editpassword-form').addEventListener('submit', async function (e) {
        e.preventDefault();

        const modal = document.getElementById('passwordModal');

        const formData = new FormData(e.target);
        formData.append('csrf_token', document.getElementById('csrf-token').value);
        const messageDiv = document.getElementById('passwordModal').querySelector('.password-errors');
        messageDiv.className = 'password-errors';
        messageDiv.innerHTML = '';
            const response = await fetch("/api/update-password.php", {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                 messageDiv.className = 'password-errors success';
                messageDiv.innerHTML = result.message;
                setTimeout(() => {
                    modal.style.display = 'none';
                    e.target.reset();
                }, 1500);
            } else {
                messageDiv.className = 'password-errors error';
                if (Array.isArray(result.errors)) {
                    result.errors.forEach(msg => {
                        messageDiv.innerHTML += `<div>${msg}</div>`;
                    });
                } else {
                    messageDiv.innerHTML = result.errors || "Erro desconhecido.";
                }
            }
    });