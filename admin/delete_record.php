<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['login_status']) || $_SESSION['login_status'] !== true) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit;
}

include 'db_con.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $type = $_POST['type'];
    
    // Determine which table to delete from
    switch($type) {
        case 'contact':
            $table = 'contact';
            break;
        case 'employee':
            $table = 'employees';
            break;
        case 'employer':
            $table = 'employerr';
            break;
        default:
            echo json_encode(["status" => "error", "message" => "Invalid record type"]);
            exit;
    }
    
    // Prepare and execute delete query
    $stmt = $con->prepare("DELETE FROM $table WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(["status" => "success", "message" => "Record deleted successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Record not found"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
    }
    
    $stmt->close();
    $con->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
