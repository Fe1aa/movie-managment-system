<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id) {
    die("Invalid movie ID.");
}

$sql = "SELECT * FROM movies WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$movie = $stmt->fetch();

if (!$movie) {
    die("Movie not found.");
}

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
    <title>Movie Details - MMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="home.php">
            Movie Management System
        </a>

        <a href="logout.php"
           class="btn btn-danger">
            Logout
        </a>

    </div>
</nav>

<div class="container mt-5">

    <a href="home.php" class="btn btn-secondary mb-4">
        Back to Movies
    </a>

    <div class="row">

        <div class="col-md-5">

            <img
                src="<?= e($movie['movie_image']) ?>"
                class="img-fluid rounded"
                alt="Movie Poster"
            >

        </div>

        <div class="col-md-7">

            <h2><?= e($movie['movie_name']) ?></h2>

            <p><?= e($movie['movie_desc']) ?></p>

            <p>
                <strong>Quality:</strong>
                <?= e($movie['movie_quality']) ?>
            </p>

            <p>
                <strong>Rating:</strong>
                <?= e($movie['movie_rating']) ?>/10
            </p>

            <hr>

            <h4>Book Tickets</h4>

            <form action="book.php" method="POST">

                <input type="hidden"
                       name="movie_id"
                       value="<?= e($movie['id']) ?>">

                <label>Number of Tickets</label>

                <input type="number"
                       name="nr_tickets"
                       min="1"
                       max="20"
                       class="form-control mb-3"
                       required>

                <label>Date</label>

                <input type="date"
                       name="date"
                       min="<?= date('Y-m-d') ?>"
                       class="form-control mb-3"
                       required>

                <label>Time</label>

                <input type="time"
                       name="time"
                       class="form-control mb-3"
                       required>

                <button type="submit"
                        class="btn btn-primary">
                    Book Now
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>