<?php
// Use centralized database connection
include 'db_con.php';

// Use the $con variable from db_con.php
$conn = $con;

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// File Upload Handling
$cv_path = "";
if (!empty($_FILES['cv']['name'])) {
    $target_dir = "uploads/";

    // Allowed extensions
    $allowed_ext = ["pdf", "doc", "docx", "jpg", "jpeg", "png"];
    $file_ext = strtolower(pathinfo($_FILES["cv"]["name"], PATHINFO_EXTENSION));

    if (in_array($file_ext, $allowed_ext)) {
        // Random filename generate
        $new_filename = uniqid("cv_", true) . "." . $file_ext;
        $cv_path = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["cv"]["tmp_name"], $cv_path)) {
            // File uploaded successfully
        } else {
            echo json_encode(["status" => "error", "message" => "File upload failed."]);
            exit;
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Only PDF, DOC, DOCX, JPG, JPEG, PNG files are allowed."]);
        exit;
    }
}

// Prepare and Bind
$stmt = $conn->prepare("INSERT INTO employees 
    (full_name, age, phone, email, education, industry, prefrd_industry, availability, type, spc_qual_lic, trades, level, 
    forklift_license, other_license, experience, vehicle, address, city, state, pincode, immigration_status, languages, cv_path) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sisssssssssssssssssssss", 
    $_POST['full-name'], $_POST['age'], $_POST['phone'], $_POST['email'], $_POST['Education'], 
    $_POST['Industry'], $_POST['prefrd_industry'], $_POST['Availability'], $_POST['Type'], $_POST['spc_qual_lic'], 
    $_POST['Trades'], $_POST['Level'], $_POST['Forklift_license'], $_POST['other_license'], 
    $_POST['Experience'], $_POST['vehicle'], $_POST['address'], $_POST['city'], $_POST['state'], $_POST['pincode'], $_POST['Immigration_Status'], 
    $_POST['Languages'], $cv_path
);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Employee added successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
