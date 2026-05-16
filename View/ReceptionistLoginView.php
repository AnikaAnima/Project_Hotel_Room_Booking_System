<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Receptionist Login</title>
    <link rel="stylesheet" href="../Asset/ReceptionistLoginStyle.css">
</head>
<body>
    <div class="login-container">

        <h1>Welcome</h1>
        <form method="post" onsubmit="return ReceptionistLogin(event)">

            <label>Email:</label>
            <input type="email" placeholder="Enter your email" id="email">

            <label>Password:</label>
            <input type="password" placeholder="Enter your password" id="password">

            <input type="submit" value="Login">

        </form>

    </div>
    <script src="../Asset/Receptionist_ajax.js"></script>
    
</body>
</html>