<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "loan_applications";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$single_result = null;

/* ✅ FIX: define descriptorspec globally, before using proc_open */
$descriptorspec = [
    0 => ["pipe", "r"],  // stdin
    1 => ["pipe", "w"],  // stdout
    2 => ["pipe", "w"]   // stderr
];

/* ================= SINGLE ================= */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_single'])) {
    $jsonData = json_encode($_POST);

    $process = proc_open("python predict.py", $descriptorspec, $pipes);
    if (is_resource($process)) {
        fwrite($pipes[0], $jsonData);
        fclose($pipes[0]);

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        proc_close($process);

        $single_result = json_decode($output, true);

        if ($single_result) {
            $stmt = $conn->prepare(
                "INSERT INTO predictions
                (name, annual_income, debt_to_income_ratio, credit_score, loan_amount, interest_rate,
                 gender, marital_status, education_level, employment_status, loan_purpose, grade_subgrade,
                 prediction, approval_probability, rejection_probability)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sddiidssssssddd",
                $_POST['name'],
                $_POST['annual_income'],
                $_POST['debt_to_income_ratio'],
                $_POST['credit_score'],
                $_POST['loan_amount'],
                $_POST['interest_rate'],
                $_POST['gender'],
                $_POST['marital_status'],
                $_POST['education_level'],
                $_POST['employment_status'],
                $_POST['loan_purpose'],
                $_POST['grade_subgrade'],
                $single_result['prediction'],
                $single_result['approval_probability'],
                $single_result['rejection_probability']
            );
            $stmt->execute();
            $stmt->close();
        }
    }
}

/* ================= BATCH ================= */
$batch_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_batch'])) {
    if (isset($_FILES['csv_file'])) {
        $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $header = fgetcsv($file);

        while ($row = fgetcsv($file)) {
            $data = array_combine($header, $row);
            $jsonData = json_encode($data);

            /* ✅ Use the same $descriptorspec defined at the top */
            $process = proc_open("python predict.py", $descriptorspec, $pipes);
            if (is_resource($process)) {
                fwrite($pipes[0], $jsonData);
                fclose($pipes[0]);

                $output = stream_get_contents($pipes[1]);
                fclose($pipes[1]);
                proc_close($process);

                $result = json_decode($output, true);
                if ($result) {
                    $stmt = $conn->prepare(
                        "INSERT INTO predictions
                        (name, annual_income, debt_to_income_ratio, credit_score, loan_amount, interest_rate,
                         gender, marital_status, education_level, employment_status, loan_purpose, grade_subgrade,
                         prediction, approval_probability, rejection_probability)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "sddiidssssssddd",
                        $data['name'],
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
                        $result['prediction'],
                        $result['approval_probability'],
                        $result['rejection_probability']
                    );
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }
        fclose($file);
        $batch_message = "Batch prediction completed successfully!";
    }
}

$history = $conn->query("SELECT * FROM predictions ORDER BY created_at DESC LIMIT 10");
$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Loan Prediction Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

   
    <style>
        body {
            background: linear-gradient(135deg, #dbeafe, #f8fafc);
            min-height: 100vh;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        h2, h3 {
            color: #0d6efd;
            font-weight: 600;
        }

        table th {
            background-color: #0d6efd !important;
            color: #ffffff;
        }
    </style>
</head>


<body class="bg-light">

<div class="container my-4">

    <h2 class="mb-3">Single Loan Prediction</h2>
    <div class="card p-4 mb-4">
        <form method="POST" class="row g-3">

            <div class="col-md-4"><input class="form-control" type="text" name="name" placeholder="Full Name" required></div>
            <div class="col-md-4"><input class="form-control" type="number" name="annual_income" placeholder="Annual Income" step="0.01" required></div>
            <div class="col-md-4"><input class="form-control" type="number" name="debt_to_income_ratio" placeholder="Debt Ratio" step="0.01" required></div>

            <div class="col-md-4"><input class="form-control" type="number" name="credit_score" placeholder="Credit Score" required></div>
            <div class="col-md-4"><input class="form-control" type="number" name="loan_amount" placeholder="Loan Amount" step="0.01" required></div>
            <div class="col-md-4"><input class="form-control" type="number" name="interest_rate" placeholder="Interest Rate" step="0.01" required></div>

            <div class="col-md-4">
                <select class="form-select" name="gender" required>
                    <option value="">Gender</option><option>Male</option><option>Female</option><option>Other</option>
                </select>
            </div>

            <div class="col-md-4">
                <select class="form-select" name="marital_status" required>
                    <option value="">Marital Status</option><option>Single</option><option>Married</option>
                    <option>Divorced</option><option>Widowed</option>
                </select>
            </div>

            <div class="col-md-4">
                <select class="form-select" name="education_level" required>
                    <option value="">Education</option><option>High School</option>
                    <option>Bachelor's</option><option>Master's</option><option>PhD</option>
                </select>
            </div>

            <div class="col-md-4">
                <select class="form-select" name="employment_status" required>
                    <option value="">Employment</option><option>Employed</option>
                    <option>Self-employed</option><option>Unemployed</option>
                </select>
            </div>

            <div class="col-md-4">
                <select class="form-select" name="loan_purpose" required>
                    <option value="">Purpose</option><option>Personal</option>
                    <option>Education</option><option>Home</option>
                    <option>Auto</option><option>Business</option>
                </select>
            </div>

            <div class="col-md-4">
                <input class="form-control" type="text" name="grade_subgrade" placeholder="Grade (A1)" required>
            </div>

            <div class="col-12">
                <button class="btn btn-primary" type="submit" name="submit_single">Predict Loan</button>
            </div>
        </form>
    </div>

    <?php if ($single_result): ?>
    <div class="alert alert-info">
    <strong>Result:</strong>
    <span class="<?= $single_result['prediction'] == 1 ? 'text-success' : 'text-danger' ?>">
        <?= $single_result["prediction"] == 1 ? "APPROVED" : "REJECTED" ?>
    </span>
    <br>
    <small>
       <strong> Approval:</strong> <?= $single_result["approval_probability"] ?>% <br>
        <strong>Rejection:</strong> <?= $single_result["rejection_probability"] ?>%
    </small>
</div>

    <?php endif; ?>

    <h2 class="mt-5">Batch Prediction</h2>
    <div class="card p-4 mb-4">
        <form method="POST" enctype="multipart/form-data">
            <input class="form-control mb-3" type="file" name="csv_file" required>
            <button class="btn btn-success" type="submit" name="submit_batch">Upload & Predict</button>
        </form>
        <?php if ($batch_message): ?>
            <div class="alert alert-success mt-3"><?= $batch_message ?></div>
        <?php endif; ?>
    </div>

    <h3> Predictions</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <tr>
                <th>ID</th><th>Name</th><th>Income</th><th>Debt</th><th>Score</th>
                <th>Loan</th><th>Rate</th><th>Purpose</th><th>Prediction</th><th>Date</th>
            </tr>
            <?php while($row = $history->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['annual_income'] ?></td>
                <td><?= $row['debt_to_income_ratio'] ?></td>
                <td><?= $row['credit_score'] ?></td>
                <td><?= $row['loan_amount'] ?></td>
                <td><?= $row['interest_rate'] ?></td>
                <td><?= $row['loan_purpose'] ?></td>
                <td><?= $row['prediction'] == 1 ? "APPROVED" : "REJECTED" ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
