<?php
// Correct include path (go one folder up into includes/)
include_once __DIR__ . '/../../includes/config.php';

// Check if form is submitted
if (isset($_POST['saveContact'])) {
    $fullName    = $conn->real_escape_string($_POST['contactName']);
    $phoneNumber = $conn->real_escape_string($_POST['contactPhone']);
    $email       = !empty($_POST['contactEmail']) ? $conn->real_escape_string($_POST['contactEmail']) : NULL;

    // Insert query with correct column names
    $sql = "INSERT INTO contacts (full_name, phone_number, email) 
            VALUES ('$fullName', '$phoneNumber', " . ($email ? "'$email'" : "NULL") . ")";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Contact saved successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>
