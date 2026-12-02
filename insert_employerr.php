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
$stmt = $conn->prepare("INSERT INTO employerr 
    (compny_name, contact_person, designation, mobile, email, website, description, applicationDate, jobDescription) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssssss", 
    $_POST['compny_name'],
    $_POST['contact_person'], 
    $_POST['designation'], 
    $_POST['mobile'],
    $_POST['email'], 
    $_POST['website'], 
    $_POST['description'], 
    $_POST['applicationDate'], 
    $_POST['jobDescription']
);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Employer details submitted successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
