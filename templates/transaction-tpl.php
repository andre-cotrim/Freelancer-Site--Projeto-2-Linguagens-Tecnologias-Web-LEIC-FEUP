<?php

declare(strict_types=1);

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/language-class.php');
require_once(__DIR__ . '/../functions/encode.php');


$db = getDatabase();
$serviceId = (int)($_POST['service_id'] ?? 0);

$service = Service::getService($db, $serviceId);
if (!$service) {
    echo "<p>Service not found.</p>";
    return;
}

function drawTransactionForm(): void
{
    global $service;

    $imagePath = getImagePath($service->imagePath);
?>
    <link rel="stylesheet" href="../../css/transaction.css">
    <main>
        <h2>Confirm Purchase</h2>
        <div>
            <img src="<?= encode($imagePath) ?>" alt="Service Image" style="max-width:200px;">
            <p><strong>Service:</strong> <?= encode($service->description) ?></p>
        </div>
        <form id="transactionForm" onsubmit="return false;">
            <input type="hidden" name="csrf_token" value="<?= encode($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="service_id" value="<?= $service->id ?>">
            <input type="hidden" name="receiver_id" value="<?= $service->providerId ?>">
            <input type="hidden" id="selectedPaymentMethod" name="payment_method" value="">

            <label for="service_language">Select Language:</label><br>
            <select id="service_language" name="service_language" required>
                <?php foreach ($service->languageIds as $index => $langId): ?>
                    <option value="<?= (int)$langId ?>">
                        <?= encode($service->languageNames[$index]) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label for="comment">Additional Comments (optional):</label><br>
            <textarea id="comment" name="comment" rows="4" cols="50" maxlength="100"></textarea><br><br>

            <label for="price_slider">Negociate Price (0 to <?= $service->price ?>):</label><br>
            <input type="range" id="price_slider" name="price_slider" min="0" max="<?= $service->price ?>" value="<?= $service->price ?>" oninput="document.getElementById('slider_value').innerText = this.value">
            <span id="slider_value"><?= $service->price ?></span><br><br>
            <button type="button" id="openPaymentModal">Choose Payment Method</button>
        </form>
    </main>

    <!-- Payment Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <h2>Payment Options</h2>
            <form id="paymentOptionsForm" onsubmit="return false;">
                <p>Please select a payment method:</p>
                <label>
                    <input type="radio" name="paymentMethod" value="mobile" checked required>
                    Mobile Payment
                </label><br>
                <label>
                    <input type="radio" name="paymentMethod" value="card" required>
                    Card
                </label><br>
                <label>
                    <input type="radio" name="paymentMethod" value="paypal" required>
                    PayPol
                </label><br><br>

                <!-- Mobile Payment Fields -->
                <div id="mobileFields" class="payment-fields active">
                    <label for="mobileNumber">Mobile Number:</label><br>
                    <input type="text" id="mobileNumber" name="mobileNumber" placeholder="e.g. +123456789" required pattern="^\+?\d{9,15}$">                </div>
                <!-- Credit Card Fields -->
                <div id="cardFields" class="payment-fields">
                    <label for="cardNumber">Card Number:</label><br>
                    <input type="text" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456" required pattern="^\d{16}$" maxlength="16">                    <label for="cardExpiry">Expiry Date:</label><br>
                    <input type="text" id="cardExpiry" name="cardExpiry" placeholder="MM/YY" required pattern="^(0[1-9]|1[0-2])\/\d{2}$" maxlength="5">                    <label for="cardCVC">CVC:</label><br>
                   <input type="text" id="cardCVC" name="cardCVC" placeholder="123" required pattern="^\d{3,4}$" maxlength="4">                </div>
                <!-- PayPol Fields -->
                <div id="paypalFields" class="payment-fields">
                    <label for="paypalEmail">PayPol Email:</label><br>
                    <input type="email" id="paypalEmail" name="paypalEmail" placeholder="your-email@example.com" required><br><br>
                    <label for="paypalPassword">PayPol Password:</label><br>
                    <input type="password" id="paypalPassword" name="paypalPassword" required minlength="8" pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+\-=\[\]{};':\\|,.<>\/?]{8,}$">                </div>
                <br>
                <button type="button" id="proceedPayment">Proceed Payment</button>
                <button type="button" id="cancelPayment">Cancel</button>
            </form>
            <p> Money will be transferred out of yout account only after the freelancer accepts your request.</p>
        </div>
    </div>
<?php } ?>