<?php
$userName = $_POST['userName'];
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$allergies = implode(', ', $_POST['allergies']); // Convert array to string
$diet = implode(', ', $_POST['diet']); // Convert array to string

// Database connection
$conn = new mysqli('localhost', 'root', '', 'neutralfood');

// Check connection
if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
} else {
    // Prepare and bind statement
    $stmt = $conn->prepare("INSERT INTO registration (userName, firstName, lastName, email, allergies, diet) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $userName, $firstName, $lastName, $email, $allergies, $diet);

    // Execute statement
    if ($stmt->execute()) {
        echo "Registered Successfully...";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();

?>
