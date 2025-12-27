<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "loan_applications";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$result = $conn->query("SELECT 
    SUM(CASE WHEN prediction LIKE 'APPROVED%' THEN 1 ELSE 0 END) AS approved,
    SUM(CASE WHEN prediction LIKE 'REJECTED%' THEN 1 ELSE 0 END) AS rejected
FROM predictions");

$data = $result->fetch_assoc();
echo json_encode([
    'approved' => (int)$data['approved'],
    'rejected' => (int)$data['rejected']
]);

$conn->close();
?>
