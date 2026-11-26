<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if (($_SESSION['is_admin'] ?? '0') != '1') {
    header("Location: home.php");
    exit();
}

$sql = "SELECT
            bookings.id,
            movies.movie_name,
            users.email,
            bookings.nr_tickets,
            bookings.date,
            bookings.time,
            bookings.approved
        FROM bookings
        INNER JOIN movies
            ON bookings.movie_id = movies.id
        INNER JOIN users
            ON bookings.user_id = users.id
        ORDER BY bookings.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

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
    <title>Bookings - MMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            MMS Admin
        </a>

        <div>
            <a href="movies.php"
               class="btn btn-outline-light">
                Movies
            </a>

            <a href="logout.php"
               class="btn btn-danger">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <h2>Movie Bookings</h2>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>Movie Name</th>
                <th>User Email</th>
                <th>Tickets</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($bookings as $booking): ?>

        <tr>
            <td><?= e($booking['movie_name']) ?></td>
            <td><?= e($booking['email']) ?></td>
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

            <td>
                <?php if ($booking['approved'] == 0): ?>

                    <form action="approve.php"
                          method="POST"
                          class="d-inline">

                        <input type="hidden"
                               name="id"
                               value="<?= e($booking['id']) ?>">

                        <button class="btn btn-success btn-sm">
                            Approve
                        </button>
                    </form>

                    <form action="decline.php"
                          method="POST"
                          class="d-inline">

                        <input type="hidden"
                               name="id"
                               value="<?= e($booking['id']) ?>">

                        <button class="btn btn-danger btn-sm">
                            Decline
                        </button>
                    </form>

                <?php else: ?>
                    Processed
                <?php endif; ?>
            </td>
        </tr>

        <?php endforeach; ?>

        </tbody>
    </table>

</div>

</body>
</html>