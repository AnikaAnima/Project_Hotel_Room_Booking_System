
function loadTodayCheckOuts(){

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/CheckOutController.php?action=GetTodayCheckOuts", true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var table = document.getElementById("checkOutTable");
            table.innerHTML = "";

            if(res.status === "success"){

                var data = res.data;

                if(data.length === 0){
                    table.innerHTML = "<tr><td colspan='6'>No check-outs scheduled for today</td></tr>";
                    return;
                }

                for(var i = 0; i < data.length; i++){
                    table.innerHTML +=
                        "<tr>" +
                            "<td>" + data[i].id + "</td>" +
                            "<td>" + data[i].guest_name + "</td>" +
                            "<td>" + data[i].room_number + "</td>" +
                            "<td>" + data[i].checkout_date + "</td>" +
                            "<td>" + data[i].payment_status + "</td>" +
                            "<td>" +
                                "<button onclick=\"prepareCheckOut(" + data[i].id + "," + data[i].room_id + ")\">Check Out</button>" +
                            "</td>" +
                        "</tr>";
                }
            }
        }
    };

    xhr.send();
}


// ===============================
// SEARCH CHECK-OUT
// ===============================
function searchCheckOut(){

    var search = document.getElementById("checkOutSearch").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/CheckOutController.php?action=SearchCheckOut&search=" + encodeURIComponent(search), true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var div = document.getElementById("checkOutResult");
            div.innerHTML = "";

            if(res.status === "success" && res.data.length > 0){

                var data = res.data;
                var html = "<table border='1'><tr><th>ID</th><th>Guest</th><th>Room</th><th>Payment</th><th>Action</th></tr>";

                for(var i = 0; i < data.length; i++){
                    html +=
                        "<tr>" +
                            "<td>" + data[i].id + "</td>" +
                            "<td>" + data[i].guest_name + "</td>" +
                            "<td>" + data[i].room_number + "</td>" +
                            "<td>" + data[i].payment_status + "</td>" +
                            "<td>" +
                                "<button onclick=\"prepareCheckOut(" + data[i].id + "," + data[i].room_id + ")\">Select</button>" +
                            "</td>" +
                        "</tr>";
                }

                html += "</table>";
                div.innerHTML = html;

            }else{
                div.innerHTML = "No checked-in guests found.";
            }
        }
    };

    xhr.send();
}


// ===============================
// PREPARE CHECK-OUT FORM
// ===============================
function prepareCheckOut(booking_id, room_id){

    document.getElementById("coBookingId").value = booking_id;
    document.getElementById("coRoomId").value    = room_id;
    document.getElementById("checkOutForm").style.display = "block";
    document.getElementById("checkOutMsg").innerHTML = "";
}


// ===============================
// DO CHECK-OUT
// ===============================
function doCheckOut(){

    var booking_id = document.getElementById("coBookingId").value;
    var room_id    = document.getElementById("coRoomId").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/CheckOutController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            document.getElementById("checkOutMsg").innerHTML = res.message;

            if(res.status === "success"){
                document.getElementById("checkOutForm").style.display = "none";
                loadTodayCheckOuts();
            }
        }
    };

    xhr.send("action=DoCheckOut&booking_id=" + booking_id + "&room_id=" + room_id);
}