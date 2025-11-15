<!DOCTYPE html>
<html>
<head>
    <title>Event Registration</title>
    <style>
        body { font-family: Arial; margin: 50px; background-color: #f0f0f0; }
        .container { background-color: white; padding: 30px; max-width: 500px; margin: 0 auto; }
        h2 { color: #333; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { background-color: green; color: white; padding: 10px 20px; border: none; margin-top: 15px; cursor: pointer; }
        .message { padding: 10px; margin-bottom: 15px; }
        .success { background-color: lightgreen; }
        .error { background-color: lightcoral; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Event Registration Form</h2>
        
        <?php
        if(isset($_GET['success'])) {
            echo '<div class="message success">Registration Successful!</div>';
        }
        if(isset($_GET['error'])) {
            echo '<div class="message error">Registration Failed!</div>';
        }
        ?>
        
        <form action="submit.php" method="POST">
            <label>Full Name:</label>
            <input type="text" name="name" required>
            
            <label>Email:</label>
            <input type="email" name="email" required>
            
            <label>Mobile Number:</label>
            <input type="text" name="mobile" pattern="[0-9]{10}" required>
            
            <label>Select Event:</label>
            <select name="event" required>
                <option value="">Choose an event</option>
                <option value="Startup Investment Summit">Startup Investment Summit</option>
                <option value="Tech Business Forum">Tech Business Forum</option>
                <option value="Investment Workshop">Investment Workshop</option>
            </select>
            
            <button type="submit">Register</button>
        </form>
        
        <br>
        <a href="view_registrations.php">View All Registrations</a>
    </div>
</body>
</html>
