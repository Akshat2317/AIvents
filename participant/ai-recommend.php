<?php
$page_title = "AI Suggestions – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$user_id = $_SESSION['user']['id'];

// Count categories of events the user joined
$score = [];
$history = mysqli_query($conn, "
    SELECT category FROM registrations
    JOIN events ON events.id = registrations.event_id
    WHERE registrations.user_id='$user_id'
");

while ($h = mysqli_fetch_assoc($history)) {
    $cat = $h['category'];
    if (!isset($score[$cat])) $score[$cat] = 0;
    $score[$cat]++;
}

arsort($score);

$bestCat = array_key_first($score);

// Recommend events based on the best category
$recommend = mysqli_query($conn, "
    SELECT * FROM events WHERE category='$bestCat' AND id NOT IN (
        SELECT event_id FROM registrations WHERE user_id='$user_id'
    )
");

?>

<div class="max-w-6xl mx-auto fade-in">
    <h2 class="text-4xl font-bold mb-6">AI-Powered Recommendations</h2>

    <?php if (!$bestCat) { ?>
        <p class="text-xl text-gray-200">You haven’t joined any events yet. Participate first!</p>
    <?php } else { ?>

        <p class="text-xl text-gray-200 mb-6">
            Based on your interests in <b><?= $bestCat ?></b>, here are some recommended events:
        </p>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php while ($e = mysqli_fetch_assoc($recommend)) { ?>
                <div class="glass-card p-6 hover-lift">
                    <h3 class="text-2xl font-bold mb-2"><?= $e['title'] ?></h3>
                    <p class="text-gray-200 mb-3"><?= $e['description'] ?></p>
                    <p class="text-sm font-semibold mb-3">
                        <?php 
                        $event_price = floatval($e['price'] ?? 0);
                        if ($event_price > 0) { ?>
                            <span class="text-yellow-300">Price: $<?= number_format($event_price, 2) ?></span>
                        <?php } else { ?>
                            <span class="text-green-300">Free Event</span>
                        <?php } ?>
                    </p>
                    <a href="confirm-participation.php?id=<?= $e['id'] ?>"
                       class="btn-primary">
                        Participate
                    </a>
                </div>
            <?php } ?>

        </div>
    <?php } ?>

</div>

<?php include "../footer.php"; ?>
