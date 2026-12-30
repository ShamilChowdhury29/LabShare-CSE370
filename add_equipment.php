
<?php
session_start();
require_once "db.php";

// Only administrators and lab staff can add equipment
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!in_array($_SESSION["role"], ["administrator", "lab_staff"], true)) {
    die("You are not authorized to add equipment.");
}

$error = "";
$success = "";

// Get categories and laboratories
$categories = $conn->query(
    "SELECT category_id, category_name
     FROM equipment_category
     ORDER BY category_name"
)->fetchAll(PDO::FETCH_ASSOC);

$labs = $conn->query(
    "SELECT lab_id, lab_name
     FROM laboratory
     ORDER BY lab_name"
)->fetchAll(PDO::FETCH_ASSOC);

// Save equipment
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["equipment_name"] ?? "");
    $category = (int)($_POST["category_id"] ?? 0);
    $lab = (int)($_POST["lab_id"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $quantity = filter_var(
        $_POST["total_quantity"] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($name === "" || $category <= 0 || $lab <= 0 ||
        $quantity === false || $quantity === null || $quantity <= 0) {

        $error = "Please enter valid equipment information.";

    } else {

        try {
            $sql = "INSERT INTO equipment
                    (equipment_name, category_id, lab_id,
                     description, total_quantity,
                     available_quantity, equipment_status)
                    VALUES
                    (:name, :category, :lab,
                     :description, :total, :available, 'available')";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                "name" => $name,
                "category" => $category,
                "lab" => $lab,
                "description" => $description,
                "total" => $quantity,
                "available" => $quantity
            ]);

            $success = "Equipment added successfully!";

        } catch (PDOException $e) {
            $error = "Unable to add equipment. Please check the information.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Equipment - LabShare</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 8px 0 18px;
            box-sizing: border-box;
        }

        button {
            background: #1d3557;
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
        }

        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">

    <h1>Add New Equipment</h1>

    <?php if ($success): ?>
        <p class="success">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Equipment Name</label>
        <input type="text" name="equipment_name" required>

        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category["category_id"] ?>">
                    <?= htmlspecialchars($category["category_name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Laboratory</label>
        <select name="lab_id" required>
            <option value="">Select Laboratory</option>
            <?php foreach ($labs as $lab): ?>
                <option value="<?= $lab["lab_id"] ?>">
                    <?= htmlspecialchars($lab["lab_name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Description</label>
        <textarea name="description" rows="4"></textarea>

        <label>Total Quantity</label>
        <input type="number" name="total_quantity" min="1" required>

        <button type="submit">Add Equipment</button>

    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>

</body>
</html>

