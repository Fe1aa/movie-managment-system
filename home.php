<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM movies ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$movies = $stmt->fetchAll();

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
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Movies - MMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a href="home.php" class="navbar-brand">
            Movie Management System
        </a>

        <div>
            <a href="myBookings.php"
               class="btn btn-outline-light">
                My Bookings
            </a>

            <?php if (($_SESSION['is_admin'] ?? '0') == '1'): ?>
                <a href="dashboard.php"
                   class="btn btn-outline-light">
                    Admin Dashboard
                </a>
            <?php endif; ?>

            <a href="logout.php"
               class="btn btn-danger">
                Logout
            </a>
        </div>

    </div>
</nav>

<section class="py-5 text-center bg-white">

    <div class="container">
        <h1>Welcome to Movie Management System</h1>

        <p class="text-muted">
            Browse movies and book your tickets!
        </p>
    </div>

</section>

<div class="container mt-5">

    <div class="row row-cols-1 row-cols-md-3 g-4">

        <?php foreach ($movies as $movie): ?>

        <div class="col">

            <div class="card h-100 shadow-sm">

                <img
                    src="<?= e($movie['movie_image']) ?>"
                    class="card-img-top"
                    style="height:300px; object-fit:cover;"
                    alt="Movie Poster"
                >

                <div class="card-body">

                    <h5 class="card-title">
                        <?= e($movie['movie_name']) ?>
                    </h5>

                    <p class="card-text">
                        <?= e($movie['movie_desc']) ?>
                    </p>

                    <p>
                        <strong>Quality:</strong>
                        <?= e($movie['movie_quality']) ?>
                    </p>

                    <p>
                        <strong>Rating:</strong>
                        <?= e($movie['movie_rating']) ?>/10
                    </p>

                    <a href="details.php?id=<?= e($movie['id']) ?>"
                       class="btn btn-primary">
                        View
                    </a>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>