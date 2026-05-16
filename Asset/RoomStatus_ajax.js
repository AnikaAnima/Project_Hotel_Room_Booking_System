function loadRoomStatus(){

    var status = document.getElementById("roomStatusFilter").value;
    var room_type_id = document.getElementById("roomTypeFilter").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET","../Controller/RoomStatusController.php?action=GetRoomStatus" +"&status="       + encodeURIComponent(status) +
        "&room_type_id=" + encodeURIComponent(room_type_id),true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var table = document.getElementById("roomStatusTable");
            table.innerHTML = "";

            if(res.status === "success"){

                var data = res.data;

                if(data.length === 0){
                    table.innerHTML = "<tr><td colspan='5'>No rooms found</td></tr>";
                    return;
                }

                for(var i = 0; i < data.length; i++){
                    table.innerHTML +=
                        "<tr>" +
                            "<td>" + data[i].room_number + "</td>" +
                            "<td>" + data[i].floor + "</td>" +
                            "<td>" + data[i].room_type_name + "</td>" +
                            "<td>" + data[i].status + "</td>" +
                            "<td>" + (data[i].notes || "-") + "</td>" +
                        "</tr>";
                }
            }
        }
    };

    xhr.send();
}