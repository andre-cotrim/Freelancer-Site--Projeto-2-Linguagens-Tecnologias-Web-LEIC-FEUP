document.querySelector('.auth-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

   const formData = new FormData();
    formData.append("email", email);
    formData.append("password", password);

    try {
    const response = await fetch("/pages/login.php", {
      method: "POST",
        body: formData
    });

    const result = await response.json();
    const messageElement = document.querySelector('.message');


    if (response.ok) {
            // Exibe mensagem de sucesso e redireciona
            messageElement.textContent = result.message;
            messageElement.className = "message success";
            setTimeout(() => {
                window.location.href = "/index.php";
            }, 1000);
        } else {
            // Exibe mensagem de erro
            messageElement.textContent = result.message;
            messageElement.className = "message error";
        }
   } catch (error) {
        console.error("Erro na requisição:", error);
        messageElement.textContent = "Internal server error.";
        messageElement.className = "message error";
    }
});