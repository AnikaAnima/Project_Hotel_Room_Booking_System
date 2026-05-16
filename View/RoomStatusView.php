
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Room Status Board</title>
    <link rel="stylesheet" href="../Asset/RoomStatusStyle.css">
</head>
<body>


   
    <div class="container">

        <h3>Current Room Status Board</h3>

        <label>Filter by Status:</label>
        <select id="roomStatusFilter" onchange="loadRoomStatus()">
            <option value="">All</option>
            <option value="available">Available</option>
            <option value="occupied">Occupied</option>
            <option value="dirty">Dirty</option>
            <option value="maintenance">Maintenance</option>
            <option value="blocked">Blocked</option>
        </select>

        <label>Filter by Type:</label>
        <select id="roomTypeFilter" onchange="loadRoomStatus()">
            <option value="">All Types</option>
            <option value="1">Standard</option>
            <option value="2">Deluxe</option>
            <option value="3">Suite</option>
        </select>

        <button onclick="loadRoomStatus()">Refresh</button>

        <br><br>

        <table border="1" width="100%">
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Floor</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody id="roomStatusTable">
            </tbody>
        </table>

    </div>

    <script src="../Asset/RoomStatus_ajax.js"></script>
    <script>
        loadRoomStatus();
    </script>
    <div class="back-section">
    <a href="ReceptionistDashboardView.php">
        <button class="back-btn">← Back Dashboard</button>
    </a>
</div>

</body>
</html>