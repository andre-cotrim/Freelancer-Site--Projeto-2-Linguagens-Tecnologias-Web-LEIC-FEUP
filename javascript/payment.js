document.querySelectorAll('input[name="paymentMethod"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        document.querySelectorAll('.payment-fields').forEach(function (div) {
            div.classList.remove('active');
        });

        if (this.value === 'mobile') {
            document.getElementById('mobileFields').classList.add('active');
        } else if (this.value === 'card') {
            document.getElementById('cardFields').classList.add('active');
        } else if (this.value === 'paypal') {
            document.getElementById('paypalFields').classList.add('active');
        }
    });
});

// Abrir o modal
document.getElementById("openPaymentModal").addEventListener("click", function () {
    document.getElementById("paymentModal").style.display = "flex";
});

// Cancelar pagamento
document.getElementById("cancelPayment").addEventListener("click", function () {
    document.getElementById("paymentModal").style.display = "none";
});

// Validar campos visíveis — sem submeter formulário
document.getElementById("proceedPayment").addEventListener("click", function () {
    const visibleInputs = document.querySelectorAll('.payment-fields.active input');
    let formIsValid = true;

    for (const input of visibleInputs) {
        if (!input.checkValidity()) {
            input.reportValidity(); // mostra erro nativo do navegador
            formIsValid = false;
            break;
        }
    }

    if (formIsValid) {
    // Pega o método de pagamento selecionado e coloca no form principal
    const selectedPaymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;
    document.getElementById("selectedPaymentMethod").value = selectedPaymentMethod;

    // Simula processamento
    const modalContent = document.querySelector("#paymentModal .modal-content");
    modalContent.innerHTML = "<h2>Processing Payment (" + selectedPaymentMethod + ")</h2><p>Please wait...</p>";

    setTimeout(function () {
        document.getElementById("paymentModal").style.display = "none";
        // Só submete o transactionForm!
        document.getElementById("transactionForm").submit();
    }, 2000);
}
});