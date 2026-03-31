<?php
$page_title = "My Events – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'organizer') {
    header("Location: ../login.php");
}

$organizer_name = mysqli_real_escape_string($conn, $_SESSION['user']['name']);
$events = mysqli_query($conn, "SELECT * FROM events WHERE organizer = '$organizer_name' ORDER BY id DESC");
?>

<div class="max-w-6xl mx-auto fade-in">

    <h2 class="text-4xl font-bold mb-6">My Created Events</h2>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php while ($e = mysqli_fetch_assoc($events)) { ?>
            <div class="glass-card p-6 hover-lift">

                <h3 class="text-2xl font-bold mb-2"><?= $e['title'] ?></h3>
                <p class="text-gray-200 mb-3"><?= $e['description'] ?></p>

                <p class="text-sm text-gray-300 mb-2"><b>Category:</b> <?= $e['category'] ?></p>

                <p class="text-sm text-gray-300 mb-2"><?= $e['date'] ?> — <?= $e['time'] ?></p>

                <?php if ($e['youtube']) { ?>
                    <a href="<?= $e['youtube'] ?>" target="_blank"
                       class="text-blue-300 underline block mb-2">
                        YouTube Live Link
                    </a>
                <?php } ?>

                <?php if ($e['zoom']) { ?>
                    <a href="<?= $e['zoom'] ?>" target="_blank"
                       class="text-blue-300 underline block mb-2">
                        Zoom Meeting Link
                    </a>
                <?php } ?>

            </div>
        <?php } ?>

    </div>

</div>

<?php include "../footer.php"; ?>
