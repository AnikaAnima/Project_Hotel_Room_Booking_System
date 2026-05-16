<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daily Report</title>
    <link rel="stylesheet" href="../Asset/DailyReportStyle.css">
</head>
<body>

    <div class="topbar">
        <h2>Hotel Front Desk — Daily Report</h2>
        
    </div>

    <div class="container">

        <h3>Daily Operations Report</h3>

        <label>Report Date:</label>
        <input type="date" id="reportDate">
        <button onclick="loadDailyReport()">Generate Report</button>

        <div id="dailyReportResult"></div>

    </div>

    <script src="../Asset/DailyReport_ajax.js"></script>
    <script>
        var today = new Date().toISOString().split('T')[0];
        document.getElementById("reportDate").value = today;
        loadDailyReport();
    </script>

</body>
</html>