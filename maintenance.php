
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "db.php";

$role = $_SESSION["role"];
$user_id = $_SESSION["user_id"];

$canManage = in_array($role, ["administrator", "lab_staff"]);

$message = "";
$error = "";

// Submit a new damage report
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["report_damage"])) {

    $equipment_id = filter_input(
        INPUT_POST,
        "equipment_id",
        FILTER_VALIDATE_INT
    );

    $problem = trim($_POST["problem_description"] ?? "");

    if (!$equipment_id || $problem === "") {
        $error = "Please select equipment and describe the problem.";
    } else {
        $check = $conn->prepare(
            "SELECT equipment_id FROM equipment WHERE equipment_id = ?"
        );
        $check->execute([$equipment_id]);

        if (!$check->fetch()) {
            $error = "Selected equipment does not exist.";
        } else {
            $stmt = $conn->prepare("
                INSERT INTO maintenance_record
                (equipment_id, reported_by, problem_description, report_date, maintenance_status)
                VALUES (?, ?, ?, CURDATE(), 'reported')
            ");

            $stmt->execute([$equipment_id, $user_id, $problem]);
            $message = "Damage report submitted successfully.";
        }
    }
}

// Update a maintenance report (administrators and lab staff only)
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_maintenance"]) &&
    $canManage) {

    $maintenance_id = filter_input(
        INPUT_POST,
        "maintenance_id",
        FILTER_VALIDATE_INT
    );

    $assigned_to = $_POST["assigned_to"] ?? "";
    $status = $_POST["maintenance_status"] ?? "";

    $allowedStatuses = [
        "reported",
        "in_progress",
        "completed"
    ];

    if (!$maintenance_id || !in_array($status, $allowedStatuses)) {
        $error = "Invalid maintenance information.";
    } else {
        $assignedValue = ($assigned_to === "")
            ? null
            : filter_var($assigned_to, FILTER_VALIDATE_INT);

        if ($assigned_to !== "" && !$assignedValue) {
            $error = "Invalid staff member.";
        } else {
            $stmt = $conn->prepare("
                UPDATE maintenance_record
                SET assigned_to = ?,
                    maintenance_status = ?,
                    maintenance_start_date =
                        CASE
                            WHEN ? = 'in_progress'
                            AND maintenance_start_date IS NULL
                            THEN CURDATE()
                            ELSE maintenance_start_date
                        END,
                    maintenance_end_date =
                        CASE
                            WHEN ? = 'completed'
                            THEN CURDATE()
                            ELSE NULL
                        END
                WHERE maintenance_id = ?
            ");

            $stmt->execute([
                $assignedValue,
                $status,
                $status,
                $status,
                $maintenance_id
            ]);

            $message = "Maintenance record updated successfully.";
        }
    }
}

// Get equipment for the damage report form
$equipmentStmt = $conn->query("
    SELECT equipment_id, equipment_name
    FROM equipment
    ORDER BY equipment_name
");
$equipmentList = $equipmentStmt->fetchAll(PDO::FETCH_ASSOC);

// Get lab staff for assignment
$staffList = [];

if ($canManage) {
    $staffStmt = $conn->query("
        SELECT user_id, full_name
        FROM `user`
        WHERE role = 'lab_staff'
        AND account_status = 'active'
        ORDER BY full_name
    ");
    $staffList = $staffStmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get maintenance reports
if ($canManage) {
    $reportStmt = $conn->query("
        SELECT
            m.*,
            e.equipment_name,
            reporter.full_name AS reporter_name,
            staff.full_name AS staff_name
        FROM maintenance_record m
        JOIN equipment e ON m.equipment_id = e.equipment_id
        JOIN `user` reporter ON m.reported_by = reporter.user_id
        LEFT JOIN `user` staff ON m.assigned_to = staff.user_id
        ORDER BY m.maintenance_id DESC
    ");
} else {
    $reportStmt = $conn->prepare("
        SELECT
            m.*,
            e.equipment_name,
            reporter.full_name AS reporter_name,
            staff.full_name AS staff_name
        FROM maintenance_record m
        JOIN equipment e ON m.equipment_id = e.equipment_id
        JOIN `user` reporter ON m.reported_by = reporter.user_id
        LEFT JOIN `user` staff ON m.assigned_to = staff.user_id
        WHERE m.reported_by = ?
        ORDER BY m.maintenance_id DESC
    ");
    $reportStmt->execute([$user_id]);
}

$reports = $reportStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance - LabShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
        }

        header {
            background: #1d3557;
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            padding: 30px;
        }

        .box {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        input, select, textarea {
            padding: 10px;
            margin: 8px 0 15px;
            width: 100%;
            max-width: 450px;
            box-sizing: border-box;
        }

        button {
            background: #2a9d8f;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1d3557;
            color: white;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        .update-form {
            min-width: 180px;
        }
    </style>
</head>

<body>

<header>
    <h1>LabShare - Maintenance</h1>
    <a href="dashboard.php">Back to Dashboard</a>
</header>

<div class="container">

    <div class="box">
        <h2>Report Equipment Damage</h2>

        <?php if ($message): ?>
            <p class="success"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Select Equipment:</label><br>

            <select name="equipment_id" required>
                <option value="">Choose equipment</option>

                <?php foreach ($equipmentList as $item): ?>
                    <option value="<?= $item["equipment_id"] ?>">
                        <?= htmlspecialchars($item["equipment_name"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <br>

            <label>Describe the Problem:</label><br>

            <textarea
                name="problem_description"
                rows="4"
                placeholder="Describe the damage or maintenance problem..."
                required
            ></textarea>

            <br>

            <button type="submit" name="report_damage">
                Submit Damage Report
            </button>
        </form>
    </div>

    <div class="box">
        <h2>Maintenance Records</h2>

        <?php if (empty($reports)): ?>
            <p>No maintenance records found.</p>
        <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Equipment</th>
                    <th>Problem</th>
                    <th>Reported By</th>
                    <th>Report Date</th>
                    <th>Assigned Staff</th>
                    <th>Status</th>
                    <?php if ($canManage): ?>
                        <th>Action</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($reports as $report): ?>
                <tr>
                    <td><?= $report["maintenance_id"] ?></td>

                    <td>
                        <?= htmlspecialchars($report["equipment_name"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report["problem_description"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report["reporter_name"]) ?>
                    </td>

                    <td><?= htmlspecialchars($report["report_date"]) ?></td>

                    <td>
                        <?= htmlspecialchars($report["staff_name"] ?? "Not assigned") ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report["maintenance_status"]) ?>
                    </td>

                    <?php if ($canManage): ?>
                    <td>
                        <form method="POST" class="update-form">

                            <input
                                type="hidden"
                                name="maintenance_id"
                                value="<?= $report["maintenance_id"] ?>"
                            >

                            <select name="assigned_to">
                                <option value="">Not assigned</option>

                                <?php foreach ($staffList as $staff): ?>
                                    <option
                                        value="<?= $staff["user_id"] ?>"
                                        <?= $report["assigned_to"] == $staff["user_id"] ? "selected" : "" ?>
                                    >
                                        <?= htmlspecialchars($staff["full_name"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <select name="maintenance_status">
                                <?php foreach (["reported", "in_progress", "completed"] as $status): ?>
                                    <option
                                        value="<?= $status ?>"
                                        <?= $report["maintenance_status"] === $status ? "selected" : "" ?>
                                    >
                                        <?= ucfirst(str_replace("_", " ", $status)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit" name="update_maintenance">
                                Update
                            </button>
                        </form>
                    </td>
                    <?php endif; ?>

                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

        <?php endif; ?>
    </div>

</div>

</body>
</html>
