<?php
$page_title = "My Event Registrations – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$user_id = $_SESSION['user']['id'];

$events = mysqli_query($conn, "
    SELECT events.* FROM registrations
    JOIN events ON events.id = registrations.event_id
    WHERE registrations.user_id = '$user_id'
");
?>

<div class="max-w-6xl mx-auto px-6 fade-in">

    <h2 class="text-3xl font-bold mb-6">My Registered Events</h2>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php while ($e = mysqli_fetch_assoc($events)) { ?>
            <div class="glass-card p-6 hover-lift">

                <h3 class="text-2xl font-bold mb-2"><?= $e['title'] ?></h3>
                <p class="text-gray-200 mb-3"><?= $e['description'] ?></p>

                <p class="text-sm text-gray-300 mb-2"><b>Category:</b> <?= $e['category'] ?></p>

                <a href="../event/event-room.php?id=<?= $e['id'] ?>" class="btn-primary">
                    Enter Event Room
                </a>

            </div>
        <?php } ?>

    </div>

</div>

<?php include "../footer.php"; ?>
