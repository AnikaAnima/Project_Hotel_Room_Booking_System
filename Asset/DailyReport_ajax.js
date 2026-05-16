function loadDailyReport(){

    var date = document.getElementById("reportDate").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/DailyReportController.php?action=GetDailyReport&date=" + encodeURIComponent(date), true);

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){

            var res = JSON.parse(xhr.responseText);
            var div = document.getElementById("dailyReportResult");

            if(res.status === "success"){

                var d = res.data;

                div.innerHTML =
                    "<hr>" +
                    "<h4>Report for: " + date + "</h4>" +
                    "<table border='1'>" +
                        "<tr><td>Total Arrivals</td><td>" + d.total_arrivals + "</td></tr>" +
                        "<tr><td>Total Departures</td><td>" + d.total_departures + "</td></tr>" +
                        "<tr><td>Walk-In Bookings</td><td>" + d.total_walkins + "</td></tr>" +
                        "<tr><td>Revenue Collected (BDT)</td><td>" + d.revenue_collected + "</td></tr>" +
                        "<tr><td>Rooms Currently Occupied</td><td>" + d.rooms_occupied + "</td></tr>" +
                        "<tr><td>Rooms Currently Available</td><td>" + d.rooms_available + "</td></tr>" +
                    "</table>";

            }else{
                div.innerHTML = "Failed to generate report.";
            }
        }
    };

    xhr.send();
}