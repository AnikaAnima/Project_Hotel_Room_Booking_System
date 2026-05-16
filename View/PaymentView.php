<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payments</title>
    <link rel="stylesheet" href="../Asset/PaymentStyle.css">
</head>
<body>  

    <div class="container">

        <h3>Process Payment</h3>

        <label>Search by Booking ID:</label><br>
        <input type="number" id="payBookingId" placeholder="Booking ID">
        <button onclick="loadBill()">Load Bill</button>

        <div id="billDetails"></div>

        <div id="paymentForm" style="display:none;">
            <hr>
            <h4>Bill Summary</h4>

            <table border="1">
                <tr><td>Base Amount</td><td id="baseAmount"></td></tr>
                <tr><td>Extras Amount</td><td id="extrasAmount"></td></tr>
                <tr><td>Discount Amount</td><td id="discountAmount"></td></tr>
                <tr><td><strong>Total</strong></td><td id="totalAmount"></td></tr>
            </table>

            <br>

            <label>Loyalty Points Balance: <span id="loyaltyBalance">0</span></label>
            <input type="hidden" id="payBillingId">
            <input type="hidden" id="payGuestId">
            <input type="hidden" id="payBookingIdHidden">

            <br>
            <label>Redeem Loyalty Points (each 100 pts = 100 BDT discount):</label>
            <input type="number" id="redeemPoints" value="0" min="0">
            <button onclick="applyLoyaltyDiscount()">Apply Discount</button>

            <br><br>

            <label>Payment Method:</label>
            <select id="paymentMethod">
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="mobile_banking">Mobile Banking</option>
            </select>

            <br><br>
            <button onclick="processPayment()">Process Payment</button>
        </div>

        <div id="paymentMsg"></div>

    </div>

    <script src="../Asset/Payment_ajax.js"></script>
    <div class="back-section">
    <a href="ReceptionistDashboardView.php">
        <button class="back-btn">← Back Dashboard</button>
    </a>
</div>

</body>
</html>