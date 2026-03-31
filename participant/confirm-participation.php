<?php
$page_title = "Confirm Participation – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'participant') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "<h1>Event not found.</h1>";
    include "../footer.php";
    exit;
}

$event_id = intval($_GET['id']);
$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id='$event_id'"));
if (!$event) {
    echo "<h1>Invalid event.</h1>";
    include "../footer.php";
    exit;
}

$user_id = $_SESSION['user']['id'];

// Check registration
$already_registered = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM registrations WHERE user_id='$user_id' AND event_id='$event_id'"));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_registered) {
    mysqli_query($conn, "INSERT INTO registrations (user_id, event_id) VALUES ('$user_id', '$event_id')");
    header("Location: my-registrations.php?success=1");
    exit;
}
?>

<div class="max-w-xl mx-auto fade-in">
    <div class="glass-card p-8">
        <h2 class="text-3xl font-bold mb-4">Confirm Participation</h2>
        <h3 class="text-2xl font-semibold mb-2"><?= htmlspecialchars($event['title']) ?></h3>
        <p class="mb-2 text-gray-200">Category: <?= htmlspecialchars($event['category']) ?></p>
        <p class="mb-2 text-gray-200">Date: <?= htmlspecialchars($event['date']) ?> | Time: <?= htmlspecialchars($event['time']) ?></p>
        <p class="mb-4 text-gray-300">Description: <?= htmlspecialchars($event['description']) ?></p>

        <?php if ($already_registered) { ?>
            <div class="bg-green-600 text-white p-3 rounded mb-4">You are already registered for this event.</div>
            <a href="my-registrations.php" class="btn-primary">Go to My Events</a>
        <?php } else { ?>
            <form method="POST">
                <button type="submit" class="btn-primary w-full">Confirm Participation</button>
            </form>
        <?php } ?>
    </div>
</div>

<?php include "../footer.php"; ?>
