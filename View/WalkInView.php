
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Walk-In Booking</title>
    <link rel="stylesheet" href="../Asset/WalkInStyle.css">
</head>
<body>

    <div class="topbar">
        <h2>Hotel Front Desk — Walk-In</h2>
        <div>
            <a href="../Controller/ReceptionistController.php?action=Logout">Logout</a>
        </div>
    </div>

    <div class="container">

        <h4>Check Room Availability</h4>

        <label>Room Type:</label>
        <select id="wiRoomType">
            <option value="">Select Room Type</option>
            <option value="1">Standard</option>
            <option value="2">Deluxe</option>
            <option value="3">Suite</option>
        </select>

        <label>Check-in Date:</label>
        <input type="date" id="wiCheckin">

        <label>Check-out Date:</label>
        <input type="date" id="wiCheckout">

        <br><br>
        <button onclick="checkWalkInAvailability()">Check Availability</button>

        <div id="wiAvailabilityResult"></div>

        <hr>

        <!-- STEP 2: Guest Details -->
        <h4>Guest Details</h4>
        <p>Search existing guest by email, or fill in details to register a new guest.</p>

        <label>Search Guest Email:</label>
        <input type="email" id="wiGuestSearch" placeholder="guest@email.com">
        <button onclick="searchWalkInGuest()">Search Guest</button>

        <div id="wiGuestResult"></div>

        <br>
        <h4>Or Register New Guest</h4>

        <label>Name:</label>
        <input type="text" id="wiName" placeholder="Full name"><br>

        <label>Email:</label>
        <input type="email" id="wiEmail" placeholder="Email"><br>

        <label>Password:</label>
        <input type="password" id="wiPassword" placeholder="Password"><br>

        <label>Phone:</label>
        <input type="text" id="wiPhone" placeholder="Phone"><br>

        <label>Nationality:</label>
        <input type="text" id="wiNationality" placeholder="Nationality"><br>

        <label>ID Number:</label>
        <input type="text" id="wiIdNumber" placeholder="National ID or Passport"><br>

        <button onclick="registerWalkInGuest()">Register Guest</button>

        <div id="wiRegisterMsg"></div>

        <hr>

        <!-- STEP 3: Create Booking -->
        <h4>Create Booking & Check-In</h4>

        <input type="hidden" id="wiGuestId">
        <input type="hidden" id="wiRoomId">

        <label>Guest ID (from search/register):</label>
        <input type="number" id="wiGuestIdDisplay" placeholder="Will auto-fill" readonly>

        <label>Room (from availability check):</label>
        <select id="wiRoomSelect"></select>

        <label>Number of Guests:</label>
        <input type="number" id="wiNumGuests" value="1" min="1">

        <br><br>
        <button onclick="createWalkInBooking()">Create Booking & Check-In</button>

        <div id="wiBookingMsg"></div>

    </div>

    <script src="../Asset/WalkIn_ajax.js"></script>
    <div class="back-section">
    <a href="ReceptionistDashboardView.php">
        <button class="back-btn">← Back Dashboard</button>
    </a>
</div>

</body>
</html>