<?php
// Use centralized database connection
include 'db_con.php';

// Use the $con variable from db_con.php
$conn = $con;

// Check Connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Prepare and Bind
$stmt = $conn->prepare("INSERT INTO contact 
    (full_name, age, mobile, email, education, prior_exp, immigrs_status, subject, message) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssssss", 
    $_POST['full_name'],
    $_POST['age'], 
    $_POST['mobile'], 
    $_POST['email'],
    $_POST['education'], 
    $_POST['prior_exp'], 
    $_POST['immigrs_status'], 
    $_POST['subject'], 
    $_POST['message']
);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Employer added successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>