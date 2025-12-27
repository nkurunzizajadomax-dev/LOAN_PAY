<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "loan_applications";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$data = $_POST;
$jsonData = json_encode($data);

$descriptorspec = [
    0 => ["pipe", "r"],
    1 => ["pipe", "w"],
    2 => ["pipe", "w"]
];

$process = proc_open("python predict.py", $descriptorspec, $pipes);

if(is_resource($process)){
    fwrite($pipes[0], $jsonData);
    fclose($pipes[0]);

    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    proc_close($process);

    $result = json_decode($output, true);

    if($result){
        $stmt = $conn->prepare("INSERT INTO predictions 
            (annual_income, debt_to_income_ratio, credit_score, loan_amount, interest_rate, gender, marital_status, education_level, employment_status, loan_purpose, grade_subgrade, prediction, approval_probability, rejection_probability)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $prediction_text = $result["prediction"] == 1 ? "APPROVED" : "REJECTED";

        $stmt->bind_param(
            "ddiidssssssddd",
            $data['annual_income'],
            $data['debt_to_income_ratio'],
            $data['credit_score'],
            $data['loan_amount'],
            $data['interest_rate'],
            $data['gender'],
            $data['marital_status'],
            $data['education_level'],
            $data['employment_status'],
            $data['loan_purpose'],
            $data['grade_subgrade'],
            $prediction_text,
            $result['approval_probability'],
            $result['rejection_probability']
        );

        $stmt->execute();
        $stmt->close();
    }

    echo json_encode($result);
}
$conn->close();
?>
<!-- working 1.1-->