function loadTodayCheckIns(){

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/CheckInController.php?action=GetTodayCheckIns", true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var table = document.getElementById("checkInTable");
            table.innerHTML = "";

            if(res.status === "success"){

                var data = res.data;

                if(data.length === 0){
                    table.innerHTML = "<tr><td colspan='8'>No check-ins scheduled for today</td></tr>";
                    return;
                }

                for(var i = 0; i < data.length; i++){
                    table.innerHTML +=
                        "<tr>" +
                            "<td>" + data[i].id + "</td>" +
                            "<td>" + data[i].guest_name + "</td>" +
                            "<td>" + data[i].room_type_name + "</td>" +
                            "<td>" + data[i].checkin_date + "</td>" +
                            "<td>" + data[i].checkout_date + "</td>" +
                            "<td>" + data[i].num_guests + "</td>" +
                            "<td>" + data[i].status + "</td>" +
                            "<td>" +
                                "<button onclick=\"prepareCheckIn(" + data[i].id + "," + data[i].room_type_id + ")\">Check In</button>" +
                            "</td>" +
                        "</tr>";
                }
            }
        }
    };

    xhr.send();
}
function searchCheckIn(){

    var search = document.getElementById("checkInSearch").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/CheckInController.php?action=SearchCheckIn&search=" + encodeURIComponent(search), true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var div = document.getElementById("checkInResult");
            div.innerHTML = "";

            if(res.status === "success" && res.data.length > 0){

                var data = res.data;
                var html = "<table border='1'><tr><th>ID</th><th>Guest</th><th>Room Type</th><th>Check-in</th><th>Status</th><th>Action</th></tr>";

                for(var i = 0; i < data.length; i++){
                    html +=
                        "<tr>" +
                            "<td>" + data[i].id + "</td>" +
                            "<td>" + data[i].guest_name + "</td>" +
                            "<td>" + data[i].room_type_name + "</td>" +
                            "<td>" + data[i].checkin_date + "</td>" +
                            "<td>" + data[i].status + "</td>" +
                            "<td>" +
                                "<button onclick=\"prepareCheckIn(" + data[i].id + "," + data[i].room_type_id + ")\">Select</button>" +
                            "</td>" +
                        "</tr>";
                }

                html += "</table>";
                div.innerHTML = html;

            }else{
                div.innerHTML = "No bookings found.";
            }
        }
    };

    xhr.send();
}
function prepareCheckIn(booking_id, room_type_id){

    document.getElementById("ciBookingId").value = booking_id;
    document.getElementById("ciRoomTypeId").value = room_type_id;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/CheckInController.php?action=GetAvailableRooms&room_type_id=" + room_type_id, true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var select = document.getElementById("ciRoomSelect");
            select.innerHTML = "";

            if(res.status === "success" && res.data.length > 0){

                for(var i = 0; i < res.data.length; i++){
                    var opt = document.createElement("option");
                    opt.value = res.data[i].id;
                    opt.text  = "Room " + res.data[i].room_number + " (Floor " + res.data[i].floor + ")";
                    select.appendChild(opt);
                }

                document.getElementById("assignRoomForm").style.display = "block";

            }else{
                document.getElementById("checkInMsg").innerHTML = "No available rooms for this type.";
            }
        }
    };

    xhr.send();
}
function doCheckIn(){

    var booking_id = document.getElementById("ciBookingId").value;
    var room_id    = document.getElementById("ciRoomSelect").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/CheckInController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            document.getElementById("checkInMsg").innerHTML = res.message;

            if(res.status === "success"){
                document.getElementById("assignRoomForm").style.display = "none";
                loadTodayCheckIns();
            }
        }
    };

    xhr.send("action=DoCheckIn&booking_id=" + booking_id + "&room_id=" + room_id);
}