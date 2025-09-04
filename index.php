<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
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

        .container {
            background: #232526;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            width: 390px;
            padding: 40px 28px 28px 28px;
            border: 1px solid #414345;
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

        label {
            font-weight: 700;
            display: block;
            margin-top: 18px;
            color: #00c6ff;
            letter-spacing: 1px;
            font-size: 1.05rem;
        }

        input {
            width: 100%;
            padding: 13px 12px;
            margin-top: 8px;
            border: 2px solid #0072ff33;
            border-radius: 12px;
            outline: none;
            font-size: 1.05rem;
            background: #2c2f34;
            color: #fff;
            transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
        }

        input:focus {
            border-color: #00c6ff;
            box-shadow: 0 0 12px #0072ff44;
            background: #232526;
        }

        button {
            width: 100%;
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
            color: #fff;
            border: none;
            padding: 16px;
            margin-top: 32px;
            font-size: 1.15rem;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 4px 16px #0072ff22;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
            transform: scale(1.07);
            box-shadow: 0 8px 32px #0072ff44;
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 28px;
            text-decoration: none;
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 1px;
            border-radius: 12px;
            padding: 10px 18px;
            box-shadow: 0 2px 8px #0072ff22;
            transition: background 0.3s, color 0.2s, box-shadow 0.2s;
        }

        .link:hover {
            background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
            color: #fff;
            box-shadow: 0 4px 16px #0072ff44;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        <form action="process.php" method="POST">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Department:</label>
            <input type="text" name="department" required>

            <label>Matric Number:</label>
            <input type="text" name="matric_number" required>

            <button type="submit">Register</button>
        </form>
        <a href="view.php" class="link">View Registered Students</a>
    </div>
</body>
</html>