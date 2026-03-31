<?php
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Load chat messages
if (isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];

    $messages = mysqli_query($conn, "
        SELECT chat.*, users.name 
        FROM chat 
        JOIN users ON users.id = chat.user_id 
        WHERE event_id='$event_id' 
        ORDER BY chat.id ASC
    ");

    if (mysqli_num_rows($messages) === 0) {
        echo "<p style='color: #999; text-align: center; padding: 20px;'>No messages yet. Start the conversation!</p>";
    }
    
    while ($m = mysqli_fetch_assoc($messages)) {
        $name = htmlspecialchars($m['name']);
        $msg = htmlspecialchars($m['message']);
        $time = isset($m['created_at']) ? date('H:i', strtotime($m['created_at'])) : date('H:i');
        $avatar = strtoupper($name[0]);
        ?>
<div style="display: flex; gap: 10px; margin-bottom: 12px; align-items: flex-start;">
    <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #6366f1 60%, #60a5fa 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">
        <?= $avatar ?>
    </div>
    <div style="flex: 1;">
        <div style="color: #e0e7ff; font-weight: 600; font-size: 0.95rem; margin-bottom: 3px;">
            <?= $name ?> <span style="color: #cbd5e1; font-size: 0.8rem; font-weight: 400;"><?= $time ?></span>
        </div>
        <div style="background: linear-gradient(135deg, rgba(35, 41, 70, 0.9) 80%, rgba(99, 102, 241, 0.8) 100%); color: #ffffff; padding: 8px 12px; border-radius: 12px; border: 1px solid #6366f1; word-break: break-word; line-height: 1.4;">
            <?= $msg ?>
        </div>
    </div>
</div>
        <?php
    }
    exit;
}

// Send a chat message
if (isset($_POST['event_id'], $_POST['message']) && isset($_SESSION['user'])) {
    $event_id = (int) $_POST['event_id'];
    $msg      = trim($_POST['message']);
    $uid      = (int) $_SESSION['user']['id'];

    // Don't save empty messages
    if ($msg !== '') {
        $msg_escaped = mysqli_real_escape_string($conn, $msg);

        // Try to insert without assuming a specific timestamp column name
        $insert_sql = "INSERT INTO chat(event_id, user_id, message) VALUES('$event_id', '$uid', '$msg_escaped')";
        $result     = mysqli_query($conn, $insert_sql);

        if (!$result) {
            // Fallback: if there is a created_at column that requires a value
            $insert_sql_with_time = "
                INSERT INTO chat(event_id, user_id, message, created_at)
                VALUES('$event_id', '$uid', '$msg_escaped', NOW())
            ";
            $result = mysqli_query($conn, $insert_sql_with_time);
        }

        if (!$result) {
            // Return error text so it's visible in Network tab / chat box if needed
            echo "Database error: " . mysqli_error($conn);
        } else {
            echo "OK";
        }
    }
    exit;
}

echo "Invalid request.";
