<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

$conn = new mysqli($servername, $username, $password, $dbname);


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM student_records WHERE id=$id");
    // Renumber IDs to be sequential from 1 to n
    $conn->query("SET @num := 0");
    $conn->query("UPDATE student_records SET id = @num := @num + 1");
    $conn->query("ALTER TABLE student_records AUTO_INCREMENT = 1");
    header("Location: view.php");
    exit;
}


$result = $conn->query("SELECT * FROM student_records");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Students</title>
    <style>
        body {
            font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #232526 0%, #414345 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .container {
            background: #232526;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            padding: 40px 28px 28px 28px;
            border: 1px solid #414345;
            max-width: 900px;
            margin: 40px auto;
            animation: fadeIn 0.8s cubic-bezier(.68,-0.55,.27,1.55);
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #00c6ff;
            margin-bottom: 32px;
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-shadow: 0 2px 8px #0072ff44;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #2c2f34;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px #0072ff22;
        }

        table th, table td {
            padding: 14px 18px;
            border: 1px solid #0072ff33;
            text-align: center;
            font-size: 1.05rem;
        }

        table th {
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
            color: #fff;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
        }

        table tr:nth-child(even) {
            background-color: #232526;
        }

        table tr:nth-child(odd) {
            background-color: #2c2f34;
        }

        table tr:hover {
            background-color: #0072ff22;
        }

        a.delete-btn {
            color: #fff;
            background: linear-gradient(90deg, #d50000 0%, #0072ff 100%);
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 2px 8px #d5000022;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
            display: inline-block;
        }

        a.delete-btn:hover {
            background: linear-gradient(90deg, #0072ff 0%, #d50000 100%);
            transform: scale(1.07);
            box-shadow: 0 4px 16px #d5000044;
        }

        a.back-link {
            display: inline-block;
            margin-top: 28px;
            text-decoration: none;
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
            color: #fff;
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 2px 8px #0072ff22;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
        }

        a.back-link:hover {
            background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
            transform: scale(1.07);
            box-shadow: 0 4px 16px #0072ff44;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registered Students</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Matric Number</th>
                <th>Action</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['full_name']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['department']; ?></td>
                <td><?= $row['matric_number']; ?></td>
                <td><a href="view.php?delete=<?= $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this student?')">Delete</a></td>
            </tr>
            <?php } ?>
        </table>
        <a href="index.php" class="back-link">Register Another Student</a>
    </div>
</body>
</html>
