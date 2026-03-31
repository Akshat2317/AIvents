<?php
$page_title = "Admin - Manage Events – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete']) && isset($_POST['event_id'])) {
    $eid = intval($_POST['event_id']);
    mysqli_query($conn, "DELETE FROM events WHERE id='$eid'");
    mysqli_query($conn, "DELETE FROM registrations WHERE event_id='$eid'");
    mysqli_query($conn, "DELETE FROM chat WHERE event_id='$eid'");
}

$events = mysqli_query($conn, "SELECT * FROM events ORDER BY id DESC");
?>

<div class="max-w-6xl mx-auto px-6 fade-in">
    <h2 class="text-3xl font-bold mb-4">Manage Events</h2>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php while ($e = mysqli_fetch_assoc($events)) { ?>
            <div class="glass-card p-6 hover-lift">
                <h3 class="text-2xl font-bold mb-2"><?= htmlspecialchars($e['title']) ?></h3>
                <p class="text-gray-200 mb-3"><?= htmlspecialchars($e['description']) ?></p>
                <p class="text-sm text-gray-300 mb-2">Category: <?= htmlspecialchars($e['category']) ?></p>
                <p class="text-sm text-gray-300 mb-2"><?= htmlspecialchars($e['date']) ?> — <?= htmlspecialchars($e['time']) ?></p>
                <div class="flex gap-2 mt-2">
                    <a href="../event/event-room.php?id=<?= $e['id'] ?>" class="bg-blue-500 hover:bg-blue-400 px-4 py-2 rounded-lg text-white">View</a>
                    <form method="POST" onsubmit="return confirm('Delete this event?');">
                        <input type="hidden" name="event_id" value="<?= $e['id'] ?>">
                        <button name="delete" class="bg-red-600 hover:bg-red-500 px-4 py-2 rounded-lg text-white">Delete</button>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

<?php include "../footer.php"; ?>
