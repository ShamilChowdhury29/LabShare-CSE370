
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "db.php";

// Get the search keyword
$search = trim($_GET["search"] ?? "");

// Search equipment by name, category, or laboratory
$sql = "SELECT * FROM v_equipment_inventory
        WHERE equipment_name LIKE :equipment_search
        AND category_name LIKE :category_search
        AND lab_name LIKE :lab_search
        ORDER BY equipment_id ASC";

if ($search !== "") {
    $sql = "SELECT * FROM v_equipment_inventory
            WHERE equipment_name LIKE :equipment_search
            OR category_name LIKE :category_search
            OR lab_name LIKE :lab_search
            ORDER BY equipment_id ASC";
}

$stmt = $conn->prepare($sql);
$keyword = "%" . $search . "%";

if ($search !== "") {
    $stmt->execute([
        "equipment_search" => $keyword,
        "category_search" => $keyword,
        "lab_search" => $keyword
    ]);
} else {
    $stmt->execute([
        "equipment_search" => "%",
        "category_search" => "%",
        "lab_search" => "%"
    ]);
}

$equipment = $stmt->fetchAll(PDO::FETCH_ASSOC);

$canManage = in_array(
    $_SESSION["role"],
    ["administrator", "lab_staff"]
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - LabShare</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f7;
        }

        header {
            background: #1d3557;
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
        }

        .logout {
            background: #e63946;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .container {
            padding: 30px;
        }

        .welcome {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .table-box {
            background: white;
            padding: 22px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1d3557;
            color: white;
        }

        tr:hover {
            background: #f1f5f9;
        }

        .add-button {
            display: inline-block;
            background: #2a9d8f;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .delete-button {
            background: #e63946;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<header>
    <h1>LabShare</h1>
    <a class="logout" href="logout.php">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h2>
            Welcome,
            <?= htmlspecialchars($_SESSION["full_name"]) ?>!
        </h2>

        <p>
            Role:
            <strong>
                <?= htmlspecialchars($_SESSION["role"]) ?>
            </strong>
        </p>

        <p>
            Welcome to the University Laboratory Equipment
            and Facility Booking System.
        </p>
        <p>
    <a href="maintenance.php">
        Maintenance and Damage Reporting
    </a>
</p>
    </div>

    <div class="table-box">

        <h2>Equipment Inventory</h2>

        <?php if ($canManage): ?>
            <a class="add-button" href="add_equipment.php">
                + Add Equipment
            </a>
        <?php endif; ?>

        <?php if (isset($_GET["deleted"])): ?>
            <p style="color: green;">Equipment deleted successfully.</p>
        <?php endif; ?>

        <p>Search for equipment by name, category, or laboratory:</p>

        <form method="GET" action="dashboard.php">

            <input
                type="text"
                name="search"
                placeholder="Search equipment..."
                value="<?= htmlspecialchars($search) ?>"
                style="padding: 10px; width: 250px;"
            >

            <button type="submit"
                style="padding: 10px 18px; cursor: pointer;">
                Search
            </button>

            <a href="dashboard.php">Clear Search</a>

        </form>

        <table>

            <thead>
                <tr>
                    <th>Equipment ID</th>
                    <th>Equipment Name</th>
                    <th>Category</th>
                    <th>Laboratory</th>
                    <th>Total Quantity</th>
                    <th>Available Quantity</th>
                    <th>Status</th>

                    <?php if ($canManage): ?>
                        <th>Action</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($equipment as $item): ?>

                    <tr>
                        <td><?= htmlspecialchars((string)$item["equipment_id"]) ?></td>

                        <td><?= htmlspecialchars($item["equipment_name"]) ?></td>

                        <td><?= htmlspecialchars($item["category_name"]) ?></td>

                        <td><?= htmlspecialchars($item["lab_name"]) ?></td>

                        <td><?= htmlspecialchars((string)$item["total_quantity"]) ?></td>

                        <td><?= htmlspecialchars((string)$item["available_quantity"]) ?></td>

                        <td><?= htmlspecialchars($item["equipment_status"]) ?></td>

                        <?php if ($canManage): ?>
                            <td>
                                <a href="edit_equipment.php?id=<?= $item["equipment_id"] ?>"
   style="background:#457b9d; color:white; padding:8px 12px;
   text-decoration:none; border-radius:5px; margin-right:5px;">
    Edit
</a>
                                <form method="POST"
                                    action="delete_equipment.php"
                                    onsubmit="return confirm('Are you sure you want to delete this equipment?');">

                                    <input type="hidden"
                                        name="equipment_id"
                                        value="<?= htmlspecialchars((string)$item["equipment_id"]) ?>">

                                    <button type="submit" class="delete-button">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>

                <?php endforeach; ?>

                <?php if (empty($equipment)): ?>
                    <tr>
                        <td colspan="<?= $canManage ? 8 : 7 ?>">
                            No equipment found.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
