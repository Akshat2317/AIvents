
<?php
$page_title = "AIvents Neo – Home";
include "header.php";
include "database/db.php";

// Fetch all events (most recent first by date/time)
$events_result = mysqli_query($conn, "SELECT * FROM events ORDER BY date DESC, time DESC, id DESC");

// Separate events into upcoming and previous based on date/time
$upcoming_events = [];
$previous_events = [];

$now = new DateTime();
while ($event = mysqli_fetch_assoc($events_result)) {
    // Build a DateTime object for event; fall back if time is missing
    $dateStr = $event['date'] ?? '';
    $timeStr = $event['time'] ?? '';
    $dateTime = null;
    if (!empty($dateStr) && !empty($timeStr)) {
        // Expecting date in Y-m-d and time in H:i or similar
        $dateTime = DateTime::createFromFormat('Y-m-d H:i', $dateStr . ' ' . $timeStr);
        if (!$dateTime) {
            // Try generic parse
            $dateTime = new DateTime($dateStr . ' ' . $timeStr);
        }
    } elseif (!empty($dateStr)) {
        $dateTime = new DateTime($dateStr);
    } else {
        // If no date at all, treat as upcoming
        $upcoming_events[] = $event;
        continue;
    }

    if ($dateTime >= $now) {
        $upcoming_events[] = $event;
    } else {
        $previous_events[] = $event;
    }
}
?>



<div class="max-w-6xl mx-auto px-6">
    <!-- Greetings and About Section -->
    <div class="glass-card p-8 mb-8 fade-in">
        <h1 class="text-4xl font-bold mb-3">Plan, Host & Attend Stunning Events</h1>
        <p class="text-lg text-slate-200 mb-2">AIvents Neo is your command center for professional, AI-assisted event management.</p>
        <p class="text-slate-300 mb-4">Discover upcoming conferences, webinars, and meetups, manage your own events, and keep participants engaged with live chat and smart recommendations.</p>
        <div class="flex flex-wrap gap-3 mt-2">
            <a href="participant/participation.php" class="btn-primary">Browse Events</a>
            <a href="organizer/organizer-dashboard.php" class="btn-secondary">For Organizers</a>
        </div>
    </div>


    <h2 class="text-4xl font-bold mb-6">Upcoming Events</h2>

    <?php if (!empty($upcoming_events)) { ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($upcoming_events as $event) { ?>
                <div class="glass-card p-6 hover-lift">

                    <h3 class="text-2xl font-bold mb-2"><?= htmlspecialchars($event['title']) ?></h3>
                    <p class="text-slate-200 mb-3"><?= htmlspecialchars($event['description']) ?></p>

                    <div class="text-sm text-slate-300 mb-2">
                        <strong>Category:</strong> <?= htmlspecialchars($event['category']) ?>
                    </div>

                    <div class="text-sm text-slate-300 mb-4">
                        <?= htmlspecialchars($event['date']) ?> <?= !empty($event['time']) ? '— ' . htmlspecialchars($event['time']) : '' ?>
                    </div>

                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'participant') { ?>
                        <a href="participant/confirm-participation.php?id=<?= $event['id'] ?>"
                           class="btn-primary">
                            Participate
                        </a>
                    <?php } else { ?>
                        <a href="participant/participation.php"
                           class="btn-primary">
                            Participate
                        </a>
                    <?php } ?>

                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <p class="text-slate-400">No upcoming events available.</p>
    <?php } ?>


    <?php if (!empty($previous_events)) { ?>
        <h2 class="text-3xl font-semibold mt-10 mb-4">Previous Events</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($previous_events as $event) { ?>
                <div class="glass-card p-6 opacity-80 hover-lift">
                    <h3 class="text-xl font-bold mb-2 text-slate-200"><?= htmlspecialchars($event['title']) ?></h3>
                    <p class="text-slate-400 mb-3"><?= htmlspecialchars($event['description']) ?></p>
                    <div class="text-sm text-slate-400 mb-2">
                        <strong>Category:</strong> <?= htmlspecialchars($event['category']) ?>
                    </div>
                    <div class="text-sm text-slate-400 mb-4">
                        <?= htmlspecialchars($event['date']) ?> <?= !empty($event['time']) ? '— ' . htmlspecialchars($event['time']) : '' ?>
                    </div>
                    <a href="event/event-room.php?id=<?= $event['id'] ?>" class="text-sm text-blue-300 underline">View details</a>
                </div>
            <?php } ?>
        </div>
    <?php } ?>

</div>

<?php include "footer.php"; ?>
