<!DOCTYPE html>
<html lang="en">
<head>
    <title>Modify Booking</title>
    <link rel="stylesheet" href="../Asset/BookingModifyStyle.css">
    <script src="../Asset/BookingModify_ajax.js"></script>

</head>
<body>

    <div class="topbar">
        <h2>Hotel Front Desk — Modify Booking</h2>
    </div>
    
    <div class="container">

        <h3>Modify Booking Dates</h3>
        <label>Booking ID:</label>
        <input type="number" id="modBookingId" placeholder="Enter Booking ID">

        <button onclick="loadBookingForModify()">Load Booking</button>
        <div id="modBookingInfo"></div>
        <div id="modifyForm" style="display:none;">
  

            <h4>Change Dates</h4>
            <input type="hidden" id="modBkId">
            <input type="hidden" id="modRoomTypeId">
            <label>New Check-in Date:</label>
            <input type="date" id="modCheckin"><br>
            <label>New Check-out Date:</label>
            <input type="date" id="modCheckout"><br>
            <br>

            <button onclick="modifyBookingDates()">Update Dates</button>
        </div>
        <div id="modMsg"></div>
        <hr>

        <h3>Early Check-In / Late Check-Out Request</h3>
        <label>Booking ID:</label>
        <input type="number" id="ecBookingId" placeholder="Enter Booking ID">


        <label>Request Type:</label>
        <select id="ecRequestType">
            <option value="early_checkin">Early Check-In</option>
            <option value="late_checkout">Late Check-Out</option>
        </select>

        <label>Requested Date/Time:</label>
        <input type="datetime-local" id="ecDateTime">
        <br><br>
        <button onclick="handleEarlyLate()">Check &amp; Approve / Decline</button>
        <div id="ecMsg"></div>
    </div>
    
    <div class="back-section">
    <a href="ReceptionistDashboardView.php">
        <button class="back-btn">← Back Dashboard</button>
    </a>

</div>
</body>
</html>