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

$stmt = $conn->query(
    "SELECT * FROM movies ORDER BY id DESC"
);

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
    <title>Manage Movies - MMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            Movie Management System
        </a>

        <div>
            <a href="dashboard.php"
               class="btn btn-outline-light">
                Dashboard
            </a>

            <a href="bookings.php"
               class="btn btn-outline-light">
                Bookings
            </a>

            <a href="logout.php"
               class="btn btn-danger">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <h2>Manage Movies</h2>

    <a href="addMovie.php"
       class="btn btn-success mb-4">
        Add New Movie
    </a>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Movie Name</th>
                <th>Description</th>
                <th>Quality</th>
                <th>Rating</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($movies as $movie): ?>

        <tr>
            <td><?= e($movie['id']) ?></td>
            <td><?= e($movie['movie_name']) ?></td>
            <td><?= e($movie['movie_desc']) ?></td>
            <td><?= e($movie['movie_quality']) ?></td>
            <td><?= e($movie['movie_rating']) ?></td>

            <td>
                <a href="edit.php?id=<?= e($movie['id']) ?>"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="delete.php"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Delete movie?')">

                    <input type="hidden"
                           name="id"
                           value="<?= e($movie['id']) ?>">

                    <button class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>
            </td>
        </tr>

        <?php endforeach; ?>

        </tbody>
    </table>

</div>

</body>
</html>