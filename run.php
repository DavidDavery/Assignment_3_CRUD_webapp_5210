<?php
// Replace with your actual details from CPanel
$servername = "localhost";
$username = "a30116261_David6219"; // Make sure to include the prefix!
$password = "gOY_sLOP_";
$database = "a30116261_db";  // Make sure to include the prefix!

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create table
$sql = "CREATE TABLE kenworth (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    model VARCHAR(100) NOT NULL,
    tagline VARCHAR(255),
    content TEXT,
    image VARCHAR(255),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Success!</h2>";
    echo "<p>Table 'kenworth' created successfully.</p>";
} else {
    echo "<h2>❌ Error</h2>";
    echo "<p>Error creating table: " . $conn->error . "</p>";
}

$conn->close();
?>