<?php
session_start();
if (!isset($_SESSION["receptionist_email"])) {
    header("Location: ../View/ReceptionistLoginView.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Receptionist Dashboard</title>
    <link rel="stylesheet" href="../Asset/ReceptionistDashboardStyle.css">
</head>
<body>

    <div class="topbar">
        <h2>Hotel Front Desk — Dashboard</h2>
        <div>
            <a href="../Controller/ReceptionistController.php?action=Logout">Logout</a>
        </div>
    </div>

    <div class="nav">
    
        <a href="CheckInView.php">Check-In</a>
        <a href="CheckOutView.php">Check-Out</a>
        <a href="WalkInView.php">Walk-In</a>
        <a href="PaymentView.php">Payments</a>
        <a href="ServiceRequestView.php">Service Requests</a>
        <a href="BookingModifyView.php">Modify Booking</a>
        <a href="RoomStatusView.php">Room Status</a>
        <a href="DailyReportView.php">Daily Report</a>
    </div>

    <div class="container">

        <h3>Today's Summary</h3>

        <div class="summary-cards" id="summaryCards">
            <div class="card">Loading...</div>
        </div>

        <h3>Available Rooms by Type</h3>
        <table border="1" width="100%">
            <thead>
                <tr>
                    <th>Room Type</th>
                    <th>Available Rooms</th>
                </tr>
            </thead>
            <tbody id="availableRoomsTable">
            </tbody>
        </table>

    </div>

    <script src="../Asset/DashboardAjax.js"></script>
    <script>
        loadDashboard();
    </script>

</body>
</html>