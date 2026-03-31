<?php
$page_title = "Create Event – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'organizer') {
    header("Location: ../login.php");
}
?>


<div class="max-w-lg mx-auto px-6 bg-white/10 backdrop-blur-lg p-8 rounded-xl shadow-xl fade-in">
    <h2 class="text-3xl mb-6 font-bold text-center">Create a New Event</h2>

    <form action="save-event.php" method="POST">
        <div class="mb-4">
            <input type="text" name="title" placeholder="Event Title"
                   class="w-full p-3 rounded-lg text-black mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        </div>
        <div class="mb-4">
            <textarea name="description" placeholder="Event Description"
                      class="w-full p-3 rounded-lg text-black h-28 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required></textarea>
        </div>
        <div class="mb-4">
            <select name="category" class="w-full p-3 rounded-lg text-black mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                <option value="">Choose Category</option>
                <option value="Technology">Technology</option>
                <option value="Business">Business</option>
                <option value="Education">Education</option>
                <option value="Workshop">Workshop</option>
                <option value="Entertainment">Entertainment</option>
            </select>
        </div>
        <div class="flex gap-4 mb-4">
            <input type="date" name="date" class="w-1/2 p-3 rounded-lg text-black focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            <input type="time" name="time" class="w-1/2 p-3 rounded-lg text-black focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        </div>
        <div class="mb-4">
            <input type="number" name="price" placeholder="Entry Price (USD)" min="0" step="0.01" value="0"
                   class="w-full p-3 rounded-lg text-black mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            <p class="text-sm text-gray-300 mt-1">Set to 0 for free events</p>
        </div>
        <div class="mb-4">
            <input type="text" name="youtube" placeholder="YouTube Live URL (optional)"
                   class="w-full p-3 rounded-lg text-black mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div class="mb-6">
            <input type="text" name="zoom" placeholder="Zoom Meeting Link (optional)"
                   class="w-full p-3 rounded-lg text-black mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <button class="btn-primary w-full">
            Save Event
        </button>
    </form>
</div>

<?php include "../footer.php"; ?>
