<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "loan_applications";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$result = $conn->query("SELECT * FROM predictions ORDER BY created_at DESC LIMIT 10");

echo "<table><tr>
<th>ID</th><th>Income</th><th>Credit Score</th><th>Loan Amount</th><th>Prediction</th>
<th>Approval %</th><th>Rejection %</th><th>Created At</th></tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['annual_income']}</td>
    <td>{$row['credit_score']}</td>
    <td>{$row['loan_amount']}</td>
    <td>{$row['prediction']}</td>
    <td>{$row['approval_probability']}</td>
    <td>{$row['rejection_probability']}</td>
    <td>{$row['created_at']}</td>
    </tr>";
}
echo "</table>";

$conn->close();
?>
