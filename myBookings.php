<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT
            bookings.id,
            movies.movie_name,
            bookings.nr_tickets,
            bookings.date,
            bookings.time,
            bookings.approved
        FROM bookings
        INNER JOIN movies
            ON bookings.movie_id = movies.id
        WHERE bookings.user_id = :user_id
        ORDER BY bookings.id DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['id']
]);

$bookings = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - MMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2>My Bookings</h2>

    <a href="home.php"
       class="btn btn-secondary mb-4">
        Back to Movies
    </a>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>Movie</th>
                <th>Tickets</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($bookings as $booking): ?>

        <tr>
            <td><?= e($booking['movie_name']) ?></td>
            <td><?= e($booking['nr_tickets']) ?></td>
            <td><?= e($booking['date']) ?></td>
            <td><?= e($booking['time']) ?></td>

            <td>
                <?php if ($booking['approved'] == 0): ?>
                    <span class="badge bg-warning text-dark">
                        Pending
                    </span>
                <?php elseif ($booking['approved'] == 1): ?>
                    <span class="badge bg-success">
                        Approved
                    </span>
                <?php else: ?>
                    <span class="badge bg-danger">
                        Declined
                    </span>
                <?php endif; ?>
            </td>
        </tr>

        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>