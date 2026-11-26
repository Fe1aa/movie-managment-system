<?php
session_start();
require_once "config.php";

if (
    !isset($_SESSION['id']) ||
    ($_SESSION['is_admin'] ?? '0') != '1'
) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: bookings.php");
    exit();
}

$id = filter_var(
    $_POST['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id) {
    die("Invalid booking ID.");
}

$sql = "UPDATE bookings
        SET approved = 2
        WHERE id = :id
          AND approved = 0";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

header("Location: bookings.php");
exit();
?>