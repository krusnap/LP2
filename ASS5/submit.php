<?php

// Connect to database
$conn = mysqli_connect('localhost', 'root', '', 'registration');

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$event = $_POST['event'];

// Insert into database
$query = "INSERT INTO registrations (name, email, mobile, event) 
          VALUES ('$name', '$email', '$mobile', '$event')";

$result = mysqli_query($conn, $query);

// Check if successful
if($result) {
    header("Location: registration.php?success=1");
} else {
    header("Location: registration.php?error=1");
}

mysqli_close($conn);

?>
