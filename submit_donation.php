<?php
// Database connection
$host = 'localhost';
$db = 'donation';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data with validation
$donor_name = isset($_POST['donor_name']) ? $_POST['donor_name'] : null;
$shelter = isset($_POST['shelter']) ? $_POST['shelter'] : null;
$location = isset($_POST['location']) ? $_POST['location'] : null;
$latitude = isset($_POST['latitude']) ? $_POST['latitude'] : null;
$longitude = isset($_POST['longitude']) ? $_POST['longitude'] : null;

// Check for missing data
if (!$donor_name || !$shelter || !$location || !$latitude || !$longitude) {
    die("All fields are required.");
}

// Prepare and bind the SQL query
$stmt = $conn->prepare("INSERT INTO donations (donor_name, shelter, location, latitude, longitude) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $donor_name, $shelter, $location, $latitude, $longitude);

// Execute the query
if ($stmt->execute()) {
    echo "Donation submitted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>