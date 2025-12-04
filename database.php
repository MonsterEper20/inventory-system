<?php
// Database connection parameters
$servername = "localhost"; // Usually 'localhost' if running locally
$username = "root";        // <<< REPLACE WITH YOUR MySQL USERNAME >>>
$password = "";            // <<< REPLACE WITH YOUR MySQL PASSWORD >>>
$dbname = "sari_sari_inventory"; // The database name we created

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  // If connection fails, stop the script and display the error
  die("Connection failed: " . $conn->connect_error);
}
?>

