<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: home.php");
    exit();
}

$user_id = $_SESSION['id'];

$movie_id = filter_var(
    $_POST['movie_id'] ?? null,
    FILTER_VALIDATE_INT
);

$nr_tickets = filter_var(
    $_POST['nr_tickets'] ?? null,
    FILTER_VALIDATE_INT
);

$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';

if (
    !$movie_id ||
    !$nr_tickets ||
    $nr_tickets < 1 ||
    $nr_tickets > 20
) {
    die("Invalid booking details.");
}

// Check if the movie exists
$stmt = $conn->prepare(
    "SELECT id FROM movies WHERE id = :id"
);

$stmt->execute([
    ':id' => $movie_id
]);

if (!$stmt->fetch()) {
    die("Movie not found.");
}

// Validate date and time
$dateObject = DateTime::createFromFormat('!Y-m-d', $date);
$timeObject = DateTime::createFromFormat('!H:i', $time);

if (
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $date ||
    !$timeObject ||
    $timeObject->format('H:i') !== $time
) {
    die("Invalid date or time.");
}

$bookingDateTime = DateTime::createFromFormat(
    'Y-m-d H:i',
    $date . ' ' . $time
);

if (!$bookingDateTime || $bookingDateTime <= new DateTime()) {
    die("Please choose a future date and time.");
}

// Save booking
$sql = "INSERT INTO bookings
        (user_id, movie_id, nr_tickets, date, time, approved)
        VALUES
        (:user_id, :movie_id, :nr_tickets,
         :date, :time, 0)";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':user_id' => $user_id,
    ':movie_id' => $movie_id,
    ':nr_tickets' => $nr_tickets,
    ':date' => $date,
    ':time' => $time
]);

header("Location: myBookings.php");
exit();
?>