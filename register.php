
<?php
session_start();
require_once "db.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (
        $full_name === "" ||
        $email === "" ||
        $password === "" ||
        $confirm_password === ""
    ) {
        $error = "Please fill in all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";

    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";

    } else {
        try {
            $check = $conn->prepare(
                "SELECT user_id FROM `user` WHERE email = ?"
            );
            $check->execute([$email]);

            if ($check->fetch()) {
                $error = "This email is already registered.";
            } else {
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare("
                    INSERT INTO `user`
                    (full_name, email, password, department, role, phone)
                    VALUES (?, ?, ?, ?, 'student', ?)
                ");

                $stmt->execute([
                    $full_name,
                    $email,
                    $hashed_password,
                    $department !== "" ? $department : null,
                    $phone !== "" ? $phone : null
                ]);

                $message = "Registration successful! You can now log in.";
            }

        } catch (PDOException $e) {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LabShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            width: 380px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #1d3557;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            background: #2a9d8f;
            color: white;
            border: none;
            padding: 12px;
            margin-top: 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        .success {
            color: green;
            text-align: center;
        }

        .error {
            color: red;
            text-align: center;
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>LabShare Registration</h2>

    <?php if ($message): ?>
        <p class="success">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name *</label>
        <input type="text" name="full_name" required
            value="<?= htmlspecialchars($_POST["full_name"] ?? "") ?>">

        <label>Email *</label>
        <input type="email" name="email" required
            value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">

        <label>Department</label>
        <input type="text" name="department"
            value="<?= htmlspecialchars($_POST["department"] ?? "") ?>">

        <label>Phone</label>
        <input type="text" name="phone"
            value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>">

        <label>Password *</label>
        <input type="password" name="password" required>

        <label>Confirm Password *</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login here</a>
    </div>

</div>

</body>
</html>
