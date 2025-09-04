<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("<div class='error'>❌ Database Connection Failed: " . $conn->connect_error . "</div>");
}


$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$department = trim($_POST['department']);
$matric_number = trim($_POST['matric_number']);


if (empty($full_name) || empty($email) || empty($department) || empty($matric_number)) {
    die("<div class='error'>⚠️ All fields are required!</div>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("<div class='error'>⚠️ Invalid email format!</div>");
}
$sql = "INSERT INTO student_records (full_name, email, department, matric_number)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $full_name, $email, $department, $matric_number);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Result</title>
    <style>
        body {
            font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #232526 0%, #414345 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .message-box {
            background: #232526;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            width: 400px;
            padding: 40px 28px 28px 28px;
            border: 1px solid #414345;
            text-align: center;
            animation: fadeIn 0.8s cubic-bezier(.68,-0.55,.27,1.55);
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .success {
            color: #00c853;
            background-color: #e8f5e9;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 1.1rem;
            font-weight: 700;
            box-shadow: 0 2px 8px #00c85322;
            letter-spacing: 0.5px;
        }
        .error {
            color: #d50000;
            background-color: #ffebee;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 1.1rem;
            font-weight: 700;
            box-shadow: 0 2px 8px #d5000022;
            letter-spacing: 0.5px;
        }
        a {
            text-decoration: none;
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
            color: #fff;
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            margin: 0 6px;
            box-shadow: 0 2px 8px #0072ff22;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
            display: inline-block;
        }
        a:hover {
            background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
            transform: scale(1.07);
            box-shadow: 0 4px 16px #0072ff44;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <?php
        if ($stmt->execute()) {
            echo "<div class='success'>✅ Student registered successfully!</div>";
            echo "<a href='view.php'>View Students</a> | <a href='index.php'>Register Another</a>";
        } else {
            echo "<div class='error'>❌ Error: " . $stmt->error . "</div>";
            echo "<a href='index.php'>Go Back</a>";
        }

        $stmt->close();
        $conn->close();
        ?>
    </div>
</body>
</html>
