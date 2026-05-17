function loadBookingForModify(){

    var booking_id = document.getElementById("modBookingId").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/BookingModifyController.php?action=GetBooking&booking_id=" + encodeURIComponent(booking_id), true);
    xhr.onreadystatechange = function(){

        if(xhr.readyState === 4 && xhr.status === 200){
            var res = JSON.parse(xhr.responseText);
            var div = document.getElementById("modBookingInfo");

            if(res.status === "success"){

                var d = res.data;

                div.innerHTML =
                    "<p>Guest: <strong>" + d.guest_name + "</strong></p>" +
                    "<p>Room Type: " + d.room_type_name + "</p>" +
                    "<p>Current Check-in: " + d.checkin_date + "</p>" +
                    "<p>Current Check-out: " + d.checkout_date + "</p>" +
                    "<p>Status: " + d.status + "</p>";

                document.getElementById("modBkId").value = d.id;
                document.getElementById("modRoomTypeId").value = d.room_type_id;
                document.getElementById("modCheckin").value = d.checkin_date;
                document.getElementById("modCheckout").value = d.checkout_date;
                document.getElementById("modifyForm").style.display = "block";
                document.getElementById("modMsg").innerHTML = "";
            }
            else{
                div.innerHTML = res.message;
                document.getElementById("modifyForm").style.display = "none";
            }
        }
    };
    xhr.send();
}

function modifyBookingDates(){

    var booking_id = document.getElementById("modBkId").value;
    var new_checkin = document.getElementById("modCheckin").value;
    var new_checkout = document.getElementById("modCheckout").value;
    var room_type_id = document.getElementById("modRoomTypeId").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/BookingModifyController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function(){

        if(xhr.readyState === 4 && xhr.status === 200){
            var res = JSON.parse(xhr.responseText);
            document.getElementById("modMsg").innerHTML = res.message;
        }
    };
    xhr.send(
        "action=ModifyDates" +
        "&booking_id=" + encodeURIComponent(booking_id) +
        "&new_checkin=" + encodeURIComponent(new_checkin) +
        "&new_checkout=" + encodeURIComponent(new_checkout) +
        "&room_type_id=" + encodeURIComponent(room_type_id)
    );
}

function handleEarlyLate(){

    var booking_id = document.getElementById("ecBookingId").value;
    var request_type = document.getElementById("ecRequestType").value;
    var datetime = document.getElementById("ecDateTime").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/BookingModifyController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    
    xhr.onreadystatechange = function(){

        if(xhr.readyState === 4 && xhr.status === 200){
            var res = JSON.parse(xhr.responseText);
            document.getElementById("ecMsg").innerHTML = res.message;
        }
    };
    xhr.send(
        "action=EarlyLate" +
        "&booking_id=" + encodeURIComponent(booking_id) +
        "&request_type=" + encodeURIComponent(request_type) +
        "&datetime=" + encodeURIComponent(datetime)
    );
}