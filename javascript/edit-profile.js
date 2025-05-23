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

document.getElementById('passwordModal').addEventListener('submit', async function (e) {
        e.preventDefault();

        const formData = new FormData(passwordForm);
        const messageDiv = document.getElementById('passwordModal').querySelector('.password-errors');
        messageDiv.className = 'password-errors';
        messageDiv.innerHTML = '';

        try {
            const response = await fetch("/pages/editclientprofile.php", {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                messageDiv.innerHTML = result.message;
                setTimeout(() => {
                    modal.style.display = 'none';
                    passwordForm.reset();
                }, 1500);
            } else {
                if (Array.isArray(result.message)) {
                    result.message.forEach(msg => {
                        messageDiv.innerHTML += {msg};
                    });
                } else {
                    messageDiv.innerHTML = result.message;
                }
            }
        } catch (error) {
            messageDiv.innerHTML = "Intern error";
        }
    });