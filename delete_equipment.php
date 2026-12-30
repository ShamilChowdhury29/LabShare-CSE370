
<?php
session_start();
require_once "db.php";

// Only administrators and lab staff can delete equipment
if (
    !isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["role"], ["administrator", "lab_staff"])
) {
    header("Location: login.php");
    exit();
}

// Only allow deletion through POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit();
}

$equipment_id = filter_input(INPUT_POST, "equipment_id", FILTER_VALIDATE_INT);

if (!$equipment_id) {
    die("Invalid equipment ID.");
}

try {
    // Check whether equipment has booking or maintenance history
    $check = $conn->prepare("
        SELECT
            (SELECT COUNT(*) FROM booking
             WHERE equipment_id = :booking_id) AS booking_count,
            (SELECT COUNT(*) FROM maintenance_record
             WHERE equipment_id = :maintenance_id) AS maintenance_count
    ");

    $check->execute([
        ":booking_id" => $equipment_id,
        ":maintenance_id" => $equipment_id
    ]);

    $records = $check->fetch(PDO::FETCH_ASSOC);

    if ($records["booking_count"] > 0 ||
        $records["maintenance_count"] > 0) {
        die("Cannot delete this equipment because it has booking or maintenance records. You can mark it as unavailable instead.");
    }

    // Delete equipment only if it has no related records
    $delete = $conn->prepare("
        DELETE FROM equipment
        WHERE equipment_id = :id
    ");

    $delete->execute([":id" => $equipment_id]);

    header("Location: dashboard.php?deleted=1");
    exit();

} catch (PDOException $e) {
    die("Unable to delete equipment. Please try again.");
}
?>
