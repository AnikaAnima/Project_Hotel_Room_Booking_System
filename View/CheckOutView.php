<!DOCTYPE html>
<html lang="en">
<head>
    <title>Check-Out</title>
    <link rel="stylesheet" href="../Asset/CheckOutStyle.css">
</head>
<body>

    <div class="topbar">
        <h2>Hotel Front Desk — Check-Out</h2>

    <div class="container">

        <h3>Today's Expected Check-Outs</h3>

        <table border="1" width="100%">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Guest Name</th>
                    <th>Room Number</th>
                    <th>Check-out Date</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="checkOutTable">
            </tbody>
        </table>

        <hr>

        <h3>Process Check-Out</h3>

        <label>Search by Room Number or Guest Name:</label><br>
        <input type="text" id="checkOutSearch" placeholder="Room number or Guest Name">
        <button onclick="searchCheckOut()">Search</button>

        <div id="checkOutResult"></div>

        <div id="checkOutForm" style="display:none;">
            <input type="visible" id="coBookingId">
            <input type="visible" id="coRoomId">
            <br>
            <button onclick="doCheckOut()">Confirm Check-Out</button>
        </div>

        <div id="checkOutMsg"></div>

    </div>

    <script src="../Asset/CheckOut_ajax.js"></script>
    <script>
        loadTodayCheckOuts();
    </script>

</body>
</html>