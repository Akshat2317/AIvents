
<?php
$page_title = "Participant Dashboard – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'participant') {
    header("Location: ../login.php");
}
$user = $_SESSION['user'];
?>


<div class="max-w-6xl mx-auto px-6 fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold mb-1">My Registered Events</h2>
            <p class="text-sm text-slate-400">Stay on top of your upcoming sessions and join rooms in one click.</p>
        </div>
        <a href="ai-recommend.php" class="btn-secondary">
            AI Suggestions
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $user_id = $_SESSION['user']['id'];
        $events = mysqli_query($conn, "
            SELECT events.* FROM registrations
            JOIN events ON events.id = registrations.event_id
            WHERE registrations.user_id = '$user_id'
        ");
        while ($e = mysqli_fetch_assoc($events)) { ?>
            <div class="glass-card p-6 hover-lift">
                <h3 class="text-2xl font-bold mb-2"><?= $e['title'] ?></h3>
                <p class="text-slate-200 mb-3"><?= $e['description'] ?></p>
                <p class="text-sm text-slate-300 mb-2"><b>Category:</b> <?= $e['category'] ?></p>
                <a href="../event/event-room.php?id=<?= $e['id'] ?>"
                   class="btn-primary">
                    Enter Event Room
                </a>
            </div>
        <?php } ?>
    </div>
</div>

<?php include "../footer.php"; ?>
