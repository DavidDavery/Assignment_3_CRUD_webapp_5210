<?php
$servername = "localhost";
$username = "a30116261_David6219"; 
$password = "gOY_sLOP_";
$database = "a30116261_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Your data object
$data = [
    "model" => "K200",
    "tagline" => "A Trucking Icon",
    "content" => "The Kenworth K200 cab-over is the perfect choice when it comes to maximising your bottom line for B-Double applications. The K200 provides operators with exceptional productivity through Application Engineering, power and versatility. Simply put you can haul bigger loads with greater ease and efficiency. Suited to most applications, the K200 is ideal for up to 26m B-Double and B-Triple applications. For the driver, the K200 defines interior space and comfort, delivering easy sleeper access and room to move with a near flat floor.",
    "image" => "https://tuhakarainab.github.io/kenworth_files/k200.jpg"
];

// Prepare the SQL statement
$stmt = $conn->prepare("INSERT INTO kenworth (model, tagline, content, image) VALUES (?, ?, ?, ?)");

// "ssss" means we are passing 4 strings
$stmt->bind_param("ssss", $data['model'], $data['tagline'], $data['content'], $data['image']);

// Execute the statement
if ($stmt->execute()) {
    echo "<h2>✅ Success!</h2>";
    echo "<p>New record for " . $data['model'] . " created successfully.</p>";
    echo "<p>New Row ID is: " . $conn->insert_id . "</p>";
} else {
    echo "<h2>❌ Error</h2>";
    echo "<p>Execution failed: " . $stmt->error . "</p>";
}

// Close connections
$stmt->close();
$conn->close();
?>