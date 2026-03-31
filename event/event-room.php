<?php
$page_title = "Event Room – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_GET['id'])) {
    echo "<h1>Event not found.</h1>";
    include "../footer.php";
    exit;
}

$event_id = $_GET['id'];
$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id='$event_id'"));

if (!$event) {
    echo "<h1>Invalid event.</h1>";
    include "../footer.php";
    exit;
}

$price = floatval($event['price'] ?? 0);
$user_id = isset($_SESSION['user']) ? $_SESSION['user']['id'] : null;
$user_role = isset($_SESSION['user']) ? $_SESSION['user']['role'] : null;

// Check registration status for participants
$has_access = false;
$is_participant = ($user_role === 'participant');

if ($is_participant && $user_id) {
    // Check if registered
    $reg_check = mysqli_query($conn, "SELECT * FROM registrations WHERE user_id='$user_id' AND event_id='$event_id'");
    $has_access = mysqli_num_rows($reg_check) > 0;
} elseif ($user_role === 'organizer' || $user_role === 'admin') {
    // Organizers and admins have access
    $has_access = true;
}

// Redirect to confirm participation if not registered
if ($is_participant && !$has_access) {
    header("Location: ../participant/confirm-participation.php?id=$event_id");
    exit;
}

// Get reviews and average rating
$reviews_query = mysqli_query($conn, "
    SELECT reviews.*, users.name 
    FROM reviews 
    JOIN users ON users.id = reviews.user_id 
    WHERE reviews.event_id='$event_id' 
    ORDER BY reviews.created_at DESC
");
$reviews = [];
$total_rating = 0;
$review_count = 0;
while ($review = mysqli_fetch_assoc($reviews_query)) {
    $reviews[] = $review;
    $total_rating += intval($review['rating']);
    $review_count++;
}
$avg_rating = $review_count > 0 ? round($total_rating / $review_count, 1) : 0;

// Check if current user has reviewed
$user_review = null;
if ($user_id && $has_access) {
    $user_review_query = mysqli_query($conn, "SELECT * FROM reviews WHERE user_id='$user_id' AND event_id='$event_id'");
    $user_review = mysqli_fetch_assoc($user_review_query);
}

// Set current event ID for JS chat loader
echo "<script>window.currentEventId = $event_id;</script>";

// Convert YouTube URL to embed format
function convertYouTubeToEmbed($url) {
    if (empty($url)) return '';
    if (strpos($url, 'youtube.com/embed/') !== false) return $url;
    if (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    return $url;
}

$event['youtube'] = convertYouTubeToEmbed($event['youtube']);
?>

<div class="max-w-6xl mx-auto fade-in">

    <div class="glass-card p-8 mb-8">
        <h2 class="text-4xl font-bold mb-2"><?= htmlspecialchars($event['title']) ?></h2>
        <p class="text-gray-200 mb-4"><?= htmlspecialchars($event['description']) ?></p>

        <p class="text-sm mb-4 text-gray-300">
            <b>Category:</b> <?= htmlspecialchars($event['category']) ?> &nbsp; | &nbsp;
            <b>Date:</b> <?= htmlspecialchars($event['date']) ?> &nbsp; | &nbsp;
            <b>Time:</b> <?= htmlspecialchars($event['time']) ?>
            <?php if ($price > 0) { ?>
                &nbsp; | &nbsp; <b>Price:</b> $<?= number_format($price, 2) ?>
            <?php } else { ?>
                &nbsp; | &nbsp; <b>Free Event</b>
            <?php } ?>
        </p>

        <?php if ($review_count > 0) { ?>
            <div class="flex items-center gap-2 mb-4">
                <span class="text-yellow-300 text-lg font-semibold"><?= $avg_rating ?></span>
                <span class="text-yellow-300">★★★★★</span>
                <span class="text-gray-400 text-sm">(<?= $review_count ?> review<?= $review_count > 1 ? 's' : '' ?>)</span>
            </div>
        <?php } ?>

        <hr class="my-6 border-white/20">

        <!-- EVENT VIDEO SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

            <!-- STREAM SECTION -->
            <div>
                <h3 class="text-2xl font-bold mb-3">Live Stream</h3>

                <?php if ($event['youtube']) { ?>
                    <iframe class="rounded-xl shadow-xl w-full h-64"
                            src="<?= $event['youtube'] ?>"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                <?php } elseif ($event['zoom']) { ?>
                    <a href="<?= $event['zoom'] ?>" target="_blank" class="btn-primary">
                        Join Zoom Meeting
                    </a>
                <?php } else { ?>
                    <p class="text-gray-300">No live stream available.</p>
                <?php } ?>
            </div>

            <!-- CHAT SECTION -->
            <div>
                <h3 class="text-2xl font-bold mb-3">Live Chat</h3>

                <div id="chatBox" class="chat-box mb-4"></div>

                <?php if ($has_access && isset($_SESSION['user'])) { ?>
                    <div class="chat-input-area">
                        <input type="text" id="chatMsg" placeholder="Type a message..."
                               class="glass-input" data-event-id="<?= $event_id ?>">
                        <button onclick="sendMessage(<?= $event_id ?>)" class="btn-primary">
                            Send
                        </button>
                    </div>
                <?php } else { ?>
                    <p class="text-gray-300 text-sm mt-2">Login and register to participate in chat.</p>
                <?php } ?>
            </div>

        </div>

        <!-- REVIEWS SECTION -->
        <hr class="my-8 border-white/20">
        
        <div class="mb-6">
            <h3 class="text-2xl font-bold mb-4">Reviews & Ratings</h3>
            
            <?php if ($has_access && isset($_SESSION['user']) && $user_role === 'participant') { ?>
                <!-- Review Form -->
                <div class="glass-card p-6 mb-6">
                    <h4 class="text-xl font-semibold mb-4"><?= $user_review ? 'Update Your Review' : 'Write a Review' ?></h4>
                    <form id="reviewForm">
                        <input type="hidden" name="event_id" value="<?= $event_id ?>">
                        <div class="mb-4">
                            <label class="block text-gray-300 mb-2">Your Rating</label>
                            <div class="flex gap-2" id="ratingStars">
                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                    <button type="button" class="text-2xl text-gray-400 hover:text-yellow-300 rating-star" data-rating="<?= $i ?>">★</button>
                                <?php } ?>
                            </div>
                            <input type="hidden" name="rating" id="ratingInput" value="<?= $user_review ? $user_review['rating'] : '0' ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-300 mb-2">Your Review</label>
                            <textarea name="review_text" rows="4" 
                                      class="glass-input w-full" 
                                      placeholder="Share your experience..."
                                      required><?= $user_review ? htmlspecialchars($user_review['review_text']) : '' ?></textarea>
                        </div>
                        <button type="submit" class="btn-primary"><?= $user_review ? 'Update Review' : 'Submit Review' ?></button>
                    </form>
                </div>
            <?php } ?>

            <!-- Reviews List -->
            <div>
                <?php if (count($reviews) > 0) { ?>
                    <div class="space-y-4">
                        <?php foreach ($reviews as $review) { ?>
                            <div class="glass-card p-4">
                                <div class="flex items-start justify-between mb-2">
                                    <div>
                                        <p class="font-semibold text-gray-200"><?= htmlspecialchars($review['name']) ?></p>
                                        <div class="flex items-center gap-1 mt-1">
                                            <?php for ($i = 1; $i <= 5; $i++) { ?>
                                                <span class="<?= $i <= $review['rating'] ? 'text-yellow-300' : 'text-gray-500' ?>">★</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-400"><?= date('M d, Y', strtotime($review['created_at'])) ?></span>
                                </div>
                                <?php if (!empty($review['review_text'])) { ?>
                                    <p class="text-gray-300 mt-2"><?= nl2br(htmlspecialchars($review['review_text'])) ?></p>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <p class="text-gray-400 text-center py-8">No reviews yet. Be the first to review this event!</p>
                <?php } ?>
            </div>
        </div>

    </div>
</div>

<script>
// Rating stars functionality
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('ratingInput');
    let selectedRating = ratingInput ? parseInt(ratingInput.value) : 0;
    
    if (stars.length > 0 && ratingInput) {
        // Set initial rating
        updateStars(selectedRating);
        
        stars.forEach(star => {
            star.addEventListener('click', function() {
                selectedRating = parseInt(this.getAttribute('data-rating'));
                ratingInput.value = selectedRating;
                updateStars(selectedRating);
            });
            
            star.addEventListener('mouseenter', function() {
                const hoverRating = parseInt(this.getAttribute('data-rating'));
                updateStars(hoverRating);
            });
        });
        
        document.getElementById('ratingStars').addEventListener('mouseleave', function() {
            updateStars(selectedRating);
        });
    }
    
    function updateStars(rating) {
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.remove('text-gray-400');
                star.classList.add('text-yellow-300');
            } else {
                star.classList.remove('text-yellow-300');
                star.classList.add('text-gray-400');
            }
        });
    }
    
    // Review form submission
    const reviewForm = document.getElementById('reviewForm');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('submit_review', '1');
            
            fetch('review-handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data === 'success') {
                    location.reload();
                } else {
                    alert('Error: ' + data);
                }
            })
            .catch(error => {
                alert('Error submitting review');
                console.error(error);
            });
        });
    }
});
</script>

<?php include "../footer.php"; ?>
