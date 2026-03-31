<?php
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'participant') {
    echo "Unauthorized";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user']['id'];
    $event_id = intval($_POST['event_id']);
    $rating = intval($_POST['rating']);
    $review_text = mysqli_real_escape_string($conn, trim($_POST['review_text'] ?? ''));
    
    // Validate rating
    if ($rating < 1 || $rating > 5) {
        echo "Invalid rating";
        exit;
    }
    
    // Check if user has registered for this event
    $reg_check = mysqli_query($conn, "SELECT * FROM registrations WHERE user_id='$user_id' AND event_id='$event_id'");
    $is_registered = mysqli_num_rows($reg_check) > 0;
    
    if (!$is_registered) {
        echo "You must register for this event before leaving a review";
        exit;
    }
    
    // Insert or update review
    mysqli_query($conn, "
        INSERT INTO reviews (user_id, event_id, rating, review_text)
        VALUES ('$user_id', '$event_id', '$rating', '$review_text')
        ON DUPLICATE KEY UPDATE
            rating = '$rating',
            review_text = '$review_text',
            created_at = CURRENT_TIMESTAMP
    ");
    
    echo "success";
} else {
    echo "Invalid request";
}
?>
