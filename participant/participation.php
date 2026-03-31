<?php
$page_title = "Participation – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>

<div class="max-w-xl mx-auto fade-in">
    <div class="glass-card p-8">

        <h2 class="text-4xl font-bold mb-6">Participate in Events</h2>

        <p class="text-lg text-gray-200 mb-6">
            Register or login to join amazing virtual events and get AI-powered recommendations!
        </p>

        <div class="flex flex-col gap-4">
            <a href="../register.php" class="btn-primary text-center">
                Create Account
            </a>

            <a href="../login.php" class="btn-secondary text-center">
                Login
            </a>
        </div>

    </div>
</div>

<?php include "../footer.php"; ?>
