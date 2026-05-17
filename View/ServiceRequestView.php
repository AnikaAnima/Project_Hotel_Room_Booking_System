<!DOCTYPE html>
<html lang="en">
<head>
    <title>Service Requests</title>
    <link rel="stylesheet" href="../Asset/ServiceRequestStyle.css">
    <script src="../Asset/ServiceRequest_ajax.js"></script>
    
</head>
<body>

    <div class="topbar">
        <h2>Hotel Front Desk — Service Requests</h2>

    <div class="container">

        <h3>Pending Guest Service Requests</h3>

        <label>Filter by Status:</label>
        <select id="srStatusFilter" onchange="loadServiceRequests()">
            <option value="">All</option>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>

        <br>

        <table border="1" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guest Name</th>
                    <th>Room</th>
                    <th>Service Type</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Requested At</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody id="serviceRequestTable">
            </tbody>
        </table>

        <div id="srMsg"></div>

    </div>

    
    <script>
        loadServiceRequests();
    </script>
    <a href="ReceptionistDashboardView.php">
        <button class="back-btn">← Back Dashboard</button>
    </a>

</body>
</html>