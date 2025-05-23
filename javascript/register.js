document.querySelector('.auth-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    const response = await fetch("/api/register.php", {
      method: "POST",
        body: formData
    });

    const result = await response.json();
    const messageElement = document.querySelector('.message');


    if (result.success) {
            messageElement.innerHTML = result.message;
            messageElement.className = "message success";
            setTimeout(() => {
                window.location.href = "/pages/login.php";
            }, 1000);
        } else {
            messageElement.innerHTML = result.message;
            messageElement.className = "message error";
        }
  
});