<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "ichinisanshi"; // Assuming you have no password set for the root user
$database = "neutral_food"; // Replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user input
$input = $_GET["food"];

// Prepare and execute SQL query
$sql = "SELECT * FROM food_data WHERE name LIKE '%$input%'";
$result = $conn->query($sql);

// Process query result
if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<strong>Name:</strong> " . $row["name"] . "<br>" .
             "<strong>Allergens:</strong> " . $row["allergens"] . "<br>" .
             "<strong>FODMAPs:</strong> " . $row["fodmaps"] . "<br><br>";
    }
} else {
    echo "No results found for '$input'.";
}

// Close connection
$conn->close();
?>
