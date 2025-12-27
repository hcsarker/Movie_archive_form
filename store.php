<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$movie_name   = trim($_POST['movie_name'] ?? '');
$movie_type   = trim($_POST['movie_type'] ?? '');
$release_date = trim($_POST['release_date'] ?? '');
$producer     = trim($_POST['producer_name'] ?? '');
$rating_raw   = trim($_POST['rating'] ?? '');

if ($movie_name === '' || $movie_type === '' || $release_date === '' || $producer === '' || $rating_raw === '') {
    header('Location: index.php?status=error&msg=' . rawurlencode('Missing required fields.'));
    exit;
}

if (!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $release_date)) {
    header('Location: index.php?status=error&msg=' . rawurlencode('Invalid release date format. Use YYYY-MM-DD.'));
    exit;
}

$rating = filter_var($rating_raw, FILTER_VALIDATE_FLOAT);
if ($rating === false || $rating < 0 || $rating > 10) {
    header('Location: index.php?status=error&msg=' . rawurlencode('Invalid rating. Provide a number between 0 and 10.'));
    exit;
}

$sql = "INSERT INTO movies (movie_name, movie_type, release_date, producer_name, rotten_tomato_rating) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    mysqli_close($conn);
    header('Location: index.php?status=error&msg=' . rawurlencode('Server error. Please try again later.'));
    exit;
}

mysqli_stmt_bind_param($stmt, "ssssd", $movie_name, $movie_type, $release_date, $producer, $rating);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header('Location: index.php?status=success&msg=' . rawurlencode('Movie details stored successfully!'));
    exit;
} else {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header('Location: index.php?status=error&msg=' . rawurlencode('Failed to store movie details.'));
    exit;
}
?>
