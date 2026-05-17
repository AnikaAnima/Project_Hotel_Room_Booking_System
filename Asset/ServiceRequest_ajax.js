function loadServiceRequests(){

    var status = document.getElementById("srStatusFilter").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/ServiceRequestController.php?action=GetServiceRequests&status=" + encodeURIComponent(status), true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var table = document.getElementById("serviceRequestTable");
            table.innerHTML = "";

            if(res.status === "success"){

                var data = res.data;

                if(data.length === 0){
                    table.innerHTML = "<tr><td colspan='8'>No service requests found</td></tr>";
                    return;
                }

                for(var i = 0; i < data.length; i++){

                    table.innerHTML +=
                        "<tr>" +
                            "<td>" + data[i].id + "</td>" +
                            "<td>" + data[i].guest_name + "</td>" +
                            "<td>" + data[i].room_number + "</td>" +
                            "<td>" + data[i].service_type + "</td>" +
                            "<td>" + (data[i].description || "-") + "</td>" +
                            "<td>" + data[i].status + "</td>" +
                            "<td>" + data[i].requested_at + "</td>" +
                            "<td>" +
                                "<select id='sr_status_" + data[i].id + "'>" +
                                    "<option value='pending'" + (data[i].status === "pending" ? " selected" : "") + ">Pending</option>" +
                                    "<option value='in_progress'" + (data[i].status === "in_progress" ? " selected" : "") + ">In Progress</option>" +
                                    "<option value='completed'" + (data[i].status === "completed" ? " selected" : "") + ">Completed</option>" +
                                "</select>" +
                                "<button onclick='updateServiceStatus(" + data[i].id + ")'>Update</button>" +
                            "</td>" +
                        "</tr>";
                }
            }
        }
    };

    xhr.send();
}

function updateServiceStatus(request_id){

    var new_status = document.getElementById("sr_status_" + request_id).value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/ServiceRequestController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            document.getElementById("srMsg").innerHTML = res.message;

            if(res.status === "success"){
                loadServiceRequests();
            }
        }
    };

    xhr.send(
        "action=UpdateServiceStatus" +
        "&request_id=" + encodeURIComponent(request_id) +
        "&new_status=" + encodeURIComponent(new_status)
    );
}