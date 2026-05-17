<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daily Report</title>
    <link rel="stylesheet" href="../Asset/DailyReportStyle.css">
    <script src="../Asset/DailyReport_ajax.js"></script>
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

    <script>
        var today = new Date().toISOString().split('T')[0];
        document.getElementById("reportDate").value = today;
        loadDailyReport();
    </script>

     <a href="ReceptionistDashboardView.php">
        <button class="back-btn">← Back Dashboard</button>
    </a>

</body>
</html>