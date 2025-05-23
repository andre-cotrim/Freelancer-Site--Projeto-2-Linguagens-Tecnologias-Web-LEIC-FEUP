document.querySelector('.auth-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    try {
    const response = await fetch("/pages/register.php", {
      method: "POST",
        body: formData
    });

    const result = await response.json();
    const messageElement = document.querySelector('.message');


    if (result.success) {
            messageElement.textContent = result.message;
            messageElement.className = "message success";
            setTimeout(() => {
                window.location.href = "/index.php";
            }, 1000);
        } else {
            messageElement.textContent = result.message;
            messageElement.className = "message error";
        }
   } catch (error) {
        messageElement.textContent = "Internal server error.";
        messageElement.className = "message error";
    }
});