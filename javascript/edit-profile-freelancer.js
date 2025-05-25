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
                    messageDiv.innerHTML = result.errors || "Unknown error.";
                }
            }
    });

    document.getElementById('editprofile-form-freelancer').addEventListener('submit', async function (e) {
    e.preventDefault(); 

    const form = e.target;

    const formData = new FormData(form);
    formData.append('csrf_token', document.getElementById('csrf-token').value);

    const messageDiv = document.querySelector('.message');

    try {
        const response = await fetch('../api/editfreelancerprofile.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();

        if (result.success) {
            messageDiv.textContent = result.message || "Profile updated successfully!";
            messageDiv.style.backgroundColor = "#e6ffed"; 
            messageDiv.style.color = "green";            
        if (result.redirect) {
            setTimeout(() => {
                window.location.href = result.redirect;
            }, 2000);
        }
        } else {
            const errorMessages = Array.isArray(result.error)
                ? result.error.join("\n")
                : result.error || "An unknown error occurred.";
            messageDiv.textContent = errorMessages;
            messageDiv.style.backgroundColor = "#ffeaea"; 
            messageDiv.style.color = "red";               
        }
} catch (err) {
    messageDiv.textContent = "An unexpected error occurred.";
    messageDiv.style.backgroundColor = "#ffeaea"; 
    messageDiv.style.color = "red";               
}
});