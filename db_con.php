

<?php
$host = "localhost"; // Change if using a remote server
$username = "u622085619_stanplacemntUz";
$password = "Stanplacemnt@123";
$database = "u622085619_stanplacemntDb";

$con = mysqli_connect($host, $username, $password, $database);
if (!$con) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
// $host = "localhost";
// $username = "root";
// $password = "";
// $database = "placementstan";

// $con = mysqli_connect($host, $username, $password, $database);
// if (!$con) {
//     die("Database Connection Failed: " . mysqli_connect_error());
// }
?>
