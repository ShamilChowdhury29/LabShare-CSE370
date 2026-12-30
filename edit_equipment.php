
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!in_array($_SESSION["role"], ["administrator", "lab_staff"], true)) {
    die("You are not authorized to edit equipment.");
}

$error = "";
$success = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid equipment ID.");
}

$stmt = $conn->prepare(
    "SELECT * FROM equipment WHERE equipment_id = ?"
);
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Equipment not found.");
}

$categories = $conn->query(
    "SELECT category_id, category_name
     FROM equipment_category ORDER BY category_name"
)->fetchAll(PDO::FETCH_ASSOC);

$labs = $conn->query(
    "SELECT lab_id, lab_name
     FROM laboratory ORDER BY lab_name"
)->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["equipment_name"] ?? "");
    $category = (int)($_POST["category_id"] ?? 0);
    $lab = (int)($_POST["lab_id"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $total = filter_var(
        $_POST["total_quantity"] ?? null,
        FILTER_VALIDATE_INT
    );
    $available = filter_var(
        $_POST["available_quantity"] ?? null,
        FILTER_VALIDATE_INT
    );
    $status = $_POST["equipment_status"] ?? "";

    if (
        $name === "" ||
        $category <= 0 ||
        $lab <= 0 ||
        $total === false || $total === null ||
        $available === false || $available === null ||
        $total < 0 || $available < 0 ||
        $available > $total ||
        !in_array($status, ["available", "unavailable", "under_maintenance"], true)
    ) {
        $error = "Please enter valid equipment information.";
    } else {
        try {
            $sql = "UPDATE equipment
                    SET equipment_name = ?,
                        category_id = ?,
                        lab_id = ?,
                        description = ?,
                        total_quantity = ?,
                        available_quantity = ?,
                        equipment_status = ?
                    WHERE equipment_id = ?";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $name, $category, $lab, $description,
                $total, $available, $status, $id
            ]);

            header("Location: dashboard.php");
            exit;

        } catch (PDOException $e) {
            $error = "Unable to update equipment. Please check your information.";
        }
    }

    $item["equipment_name"] = $name;
    $item["category_id"] = $category;
    $item["lab_id"] = $lab;
    $item["description"] = $description;
    $item["total_quantity"] = $total;
    $item["available_quantity"] = $available;
    $item["equipment_status"] = $status;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Equipment - LabShare</title>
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
.error { color: red; }
</style>
</head>
<body>

<div class="container">

<h1>Edit Equipment</h1>

<?php if ($error): ?>
<p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">

<label>Equipment Name</label>
<input type="text" name="equipment_name"
value="<?= htmlspecialchars($item["equipment_name"]) ?>" required>

<label>Category</label>
<select name="category_id" required>
<?php foreach ($categories as $category): ?>
<option value="<?= $category["category_id"] ?>"
<?= $item["category_id"] == $category["category_id"] ? "selected" : "" ?>>
<?= htmlspecialchars($category["category_name"]) ?>
</option>
<?php endforeach; ?>
</select>

<label>Laboratory</label>
<select name="lab_id" required>
<?php foreach ($labs as $lab): ?>
<option value="<?= $lab["lab_id"] ?>"
<?= $item["lab_id"] == $lab["lab_id"] ? "selected" : "" ?>>
<?= htmlspecialchars($lab["lab_name"]) ?>
</option>
<?php endforeach; ?>
</select>

<label>Description</label>
<textarea name="description" rows="4"><?= htmlspecialchars($item["description"] ?? "") ?></textarea>

<label>Total Quantity</label>
<input type="number" name="total_quantity" min="0"
value="<?= htmlspecialchars((string)$item["total_quantity"]) ?>" required>

<label>Available Quantity</label>
<input type="number" name="available_quantity" min="0"
value="<?= htmlspecialchars((string)$item["available_quantity"]) ?>" required>

<label>Equipment Status</label>
<select name="equipment_status" required>
<?php foreach (["available", "unavailable", "under_maintenance"] as $s): ?>
<option value="<?= $s ?>"
<?= $item["equipment_status"] === $s ? "selected" : "" ?>>
<?= htmlspecialchars(ucwords(str_replace("_", " ", $s))) ?>
</option>
<?php endforeach; ?>
</select>

<button type="submit">Update Equipment</button>

</form>

<p><a href="dashboard.php">Back to Dashboard</a></p>

</div>
</body>
</html>
