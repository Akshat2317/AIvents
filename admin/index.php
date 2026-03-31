<?php
$page_title = "Admin Dashboard – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Counts
$users_q = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
$users = mysqli_fetch_assoc($users_q)['c'];
$events_q = mysqli_query($conn, "SELECT COUNT(*) as c FROM events");
$events = mysqli_fetch_assoc($events_q)['c'];
$regs_q = mysqli_query($conn, "SELECT COUNT(*) as c FROM registrations");
$regs = mysqli_fetch_assoc($regs_q)['c'];
?>

<div class="max-w-6xl mx-auto px-6 fade-in">
    <h2 class="text-3xl font-bold mb-4">Admin Dashboard</h2>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="glass-card p-6 text-center">
            <h3 class="text-2xl font-bold"><?= $users ?></h3>
            <p class="text-gray-200">Registered users</p>
        </div>
        <div class="glass-card p-6 text-center">
            <h3 class="text-2xl font-bold"><?= $events ?></h3>
            <p class="text-gray-200">Events</p>
        </div>
        <div class="glass-card p-6 text-center">
            <h3 class="text-2xl font-bold"><?= $regs ?></h3>
            <p class="text-gray-200">Registrations</p>
        </div>
    </div>

    <div class="flex gap-4 mb-6">
        <a href="users.php" class="bg-blue-500 hover:bg-blue-400 px-4 py-2 rounded-lg">Manage Users</a>
        <a href="events.php" class="bg-purple-500 hover:bg-purple-400 px-4 py-2 rounded-lg">Manage Events</a>
    </div>

</div>

<?php include "../footer.php"; ?>
