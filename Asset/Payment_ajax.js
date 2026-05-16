function loadBill(){

    var booking_id = document.getElementById("payBookingId").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/PaymentController.php?action=GetBill&booking_id=" + encodeURIComponent(booking_id), true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);

            if(res.status === "success"){

                var d = res.data;

                document.getElementById("baseAmount").innerHTML    = d.base_amount;
                document.getElementById("extrasAmount").innerHTML  = d.extras_amount;
                document.getElementById("discountAmount").innerHTML = d.discount_amount;
                document.getElementById("totalAmount").innerHTML   = d.total_amount;
                document.getElementById("loyaltyBalance").innerHTML = d.loyalty_balance || 0;

                document.getElementById("payBillingId").value      = d.billing_id;
                document.getElementById("payGuestId").value        = d.guest_id;
                document.getElementById("payBookingIdHidden").value = d.booking_id;

                document.getElementById("paymentForm").style.display = "block";
                document.getElementById("billDetails").innerHTML = "";

                if(d.payment_status === "paid"){
                    document.getElementById("billDetails").innerHTML = "<strong>This bill is already paid.</strong>";
                    document.getElementById("paymentForm").style.display = "none";
                }

            }else{
                document.getElementById("billDetails").innerHTML = res.message;
                document.getElementById("paymentForm").style.display = "none";
            }
        }
    };

    xhr.send();
}
function applyLoyaltyDiscount(){

    var billing_id    = document.getElementById("payBillingId").value;
    var guest_id      = document.getElementById("payGuestId").value;
    var booking_id    = document.getElementById("payBookingIdHidden").value;
    var redeem_points = document.getElementById("redeemPoints").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/PaymentController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            document.getElementById("paymentMsg").innerHTML = res.message;

            if(res.status === "success"){
                loadBill();
            }
        }
    };

    xhr.send(
        "action=ApplyLoyalty" +
        "&billing_id="    + encodeURIComponent(billing_id) +
        "&guest_id="      + encodeURIComponent(guest_id) +
        "&booking_id="    + encodeURIComponent(booking_id) +
        "&redeem_points=" + encodeURIComponent(redeem_points)
    );
}
function processPayment(){

    var billing_id     = document.getElementById("payBillingId").value;
    var payment_method = document.getElementById("paymentMethod").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/PaymentController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            document.getElementById("paymentMsg").innerHTML = res.message;

            if(res.status === "success"){
                document.getElementById("paymentForm").style.display = "none";
            }
        }
    };

    xhr.send(
        "action=ProcessPayment" +
        "&billing_id="     + encodeURIComponent(billing_id) +
        "&payment_method=" + encodeURIComponent(payment_method)
    );
}