<!DOCTYPE html>
<html lang="en">
<head>
    <title>Check-In</title>
    <link rel="stylesheet" href="../Asset/CheckInStyle.css">
</head>
<body>

    <div class="topbar">
        <h2>Hotel Front Desk — Check-In</h2>
    <div class="container">

        <h3>Today's Check-In List</h3>

        <table border="1" width="100%">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Guest Name</th>
                    <th>Room Type</th>
                    <th>Check-in Date</th>
                    <th>Check-out Date</th>
                    <th>Guests</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="checkInTable">
            </tbody>
        </table>

        <hr>

        <h3>Process Check-In</h3>

        <label>Search by Booking ID or Guest Name:</label><br>
        <input type="text" id="checkInSearch" placeholder="Booking ID or Guest Name">
        <button onclick="searchCheckIn()">Search</button>

        <div id="checkInResult"></div>

        <div id="assignRoomForm" style="display:none;">
            <h4>Assign Room</h4>
            <input type="hidden" id="ciBookingId">
            <input type="hidden" id="ciRoomTypeId">

            <label>Select Available Room:</label>
            <select id="ciRoomSelect"></select>

            <br><br>
            <button onclick="doCheckIn()">Confirm Check-In</button>
        </div>

        <div id="checkInMsg"></div>

    </div>

    <script src="../Asset/CheckIn_ajax.js"></script>
    <script>
        loadTodayCheckIns();
    </script>
    <div class="back-section">
    <a href="ReceptionistDashboardView.php">
        <button class="back-btn">← Back Dashboard</button>
    </a>
</div>

</body>
</html>