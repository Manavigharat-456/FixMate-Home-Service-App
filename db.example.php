
<?php
$conn = new mysqli("localhost", "root", "", "home_services");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
