
<?php
$page_title = "Organizer Dashboard – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'organizer') {
    header("Location: ../login.php");
}

$user = $_SESSION['user'];
?>



<div class="max-w-4xl mx-auto px-6 fade-in">
    <div class="glass-card p-8">
        <h2 class="text-3xl font-bold mb-1">Organizer Console</h2>
        <p class="text-sm text-slate-400 mb-5">Signed in as <span class="font-semibold text-slate-200"><?= htmlspecialchars($user['name']) ?></span></p>
        <p class="text-slate-200 mb-6">Plan and manage your events, from registration to live experience.</p>

        <div class="flex flex-wrap gap-3">
            <a href="create-event.php" class="btn-primary">
                Create New Event
            </a>

            <a href="organizer-events.php" class="btn-secondary">
                My Events
            </a>
        </div>
    </div>
</div>

<?php include "../footer.php"; ?>
