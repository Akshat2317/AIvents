<?php
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'organizer') {
    header("Location: ../login.php");
    exit;
}

$title = mysqli_real_escape_string($conn, $_POST['title']);
$desc = mysqli_real_escape_string($conn, $_POST['description']);
$cat = mysqli_real_escape_string($conn, $_POST['category']);
$date = mysqli_real_escape_string($conn, $_POST['date']);
$time = mysqli_real_escape_string($conn, $_POST['time']);
$price = floatval($_POST['price']);
$yt = mysqli_real_escape_string($conn, $_POST['youtube'] ?? '');
$zoom = mysqli_real_escape_string($conn, $_POST['zoom'] ?? '');

// Save the organizer's name in the event
$organizer = mysqli_real_escape_string($conn, $_SESSION['user']['name']);
mysqli_query($conn, "
    INSERT INTO events(title, description, category, date, time, price, youtube, zoom, organizer)
    VALUES('$title', '$desc', '$cat', '$date', '$time', '$price', '$yt', '$zoom', '$organizer')
");

header("Location: organizer-events.php");
exit;
?>
