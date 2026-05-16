function checkWalkInAvailability(){

    var room_type_id = document.getElementById("wiRoomType").value;
    var checkin      = document.getElementById("wiCheckin").value;
    var checkout     = document.getElementById("wiCheckout").value;

    if(!room_type_id || !checkin || !checkout){
        alert("Please select room type and dates.");
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open("GET","../Controller/WalkInController.php?action=CheckAvailability" +"&room_type_id=" + encodeURIComponent(room_type_id) +"&checkin="      + encodeURIComponent(checkin) +
        "&checkout="+ encodeURIComponent(checkout),true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var div = document.getElementById("wiAvailabilityResult");
            var select = document.getElementById("wiRoomSelect");

            select.innerHTML = "";
            div.innerHTML = "";

            if(res.status === "success" && res.data.length > 0){

                div.innerHTML = res.data.length + " room(s) available.";

                for(var i = 0; i < res.data.length; i++){
                    var opt = document.createElement("option");
                    opt.value = res.data[i].id;
                    opt.setAttribute("data-type", room_type_id);
                    opt.text = "Room " + res.data[i].room_number +
                               " (Floor " + res.data[i].floor + ") — " +
                               res.data[i].room_type_name +
                               " — " + res.data[i].price_per_night + " BDT/night";
                    select.appendChild(opt);
                }

            }else{
                div.innerHTML = "No rooms available for the selected dates.";
            }
        }
    };

    xhr.send();
}



function searchWalkInGuest(){

    var email = document.getElementById("wiGuestSearch").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/WalkInController.php?action=SearchGuest&email=" + encodeURIComponent(email), true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var div = document.getElementById("wiGuestResult");

            if(res.status === "success"){

                var d = res.data;
                div.innerHTML = "Guest found: <strong>" + d.name + "</strong> (ID: " + d.id + ")";

                document.getElementById("wiGuestId").value          = d.id;
                document.getElementById("wiGuestIdDisplay").value   = d.id;

            }else{
                div.innerHTML = "Guest not found. Please register below.";
            }
        }
    };

    xhr.send();
}

function registerWalkInGuest(){

    var name        = document.getElementById("wiName").value;
    var email       = document.getElementById("wiEmail").value;
    var password    = document.getElementById("wiPassword").value;
    var phone       = document.getElementById("wiPhone").value;
    var nationality = document.getElementById("wiNationality").value;
    var id_number   = document.getElementById("wiIdNumber").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/WalkInController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            document.getElementById("wiRegisterMsg").innerHTML = res.message;

            if(res.status === "success"){
                document.getElementById("wiGuestId").value  = res.guest_id;
                document.getElementById("wiGuestIdDisplay").value = res.guest_id;
            }
        }
    };

    xhr.send(
        "action=RegisterGuest" +
        "&name="        + encodeURIComponent(name) +
        "&email="       + encodeURIComponent(email) +
        "&password="    + encodeURIComponent(password) +
        "&phone="       + encodeURIComponent(phone) +
        "&nationality=" + encodeURIComponent(nationality) +
        "&id_number="   + encodeURIComponent(id_number)
    );
}

function createWalkInBooking(){

    var guest_id   = document.getElementById("wiGuestId").value;
    var room_id    = document.getElementById("wiRoomSelect").value;
    var checkin    = document.getElementById("wiCheckin").value;
    var checkout   = document.getElementById("wiCheckout").value;
    var num_guests = document.getElementById("wiNumGuests").value;
    var room_type_id = document.getElementById("wiRoomType").value;

    if(!guest_id){
        alert("Please search for or register a guest first.");
        return;
    }

    if(!room_id){
        alert("Please check availability and select a room.");
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/WalkInController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            document.getElementById("wiBookingMsg").innerHTML = res.message;
        }
    };

    xhr.send(
        "action=CreateWalkIn" +
        "&guest_id="     + encodeURIComponent(guest_id) +
        "&room_id="      + encodeURIComponent(room_id) +
        "&room_type_id=" + encodeURIComponent(room_type_id) +
        "&checkin="      + encodeURIComponent(checkin) +
        "&checkout="     + encodeURIComponent(checkout) +
        "&num_guests="   + encodeURIComponent(num_guests)
    );
}