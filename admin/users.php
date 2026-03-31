<?php
$page_title = "Admin - Manage Users – AIvents Neo";
include "../header.php";
include "../database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle role change / delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete']) && isset($_POST['user_id'])) {
        $uid = intval($_POST['user_id']);
        mysqli_query($conn, "DELETE FROM users WHERE id='$uid'");
        // also remove registrations and chats optionally
        mysqli_query($conn, "DELETE FROM registrations WHERE user_id='$uid'");
    }
    if (isset($_POST['change_role']) && isset($_POST['user_id']) && isset($_POST['role'])) {
        $uid = intval($_POST['user_id']);
        $role = mysqli_real_escape_string($conn, $_POST['role']);
        mysqli_query($conn, "UPDATE users SET role='$role' WHERE id='$uid'");
    }
}

$users = mysqli_query($conn, "SELECT id, name, email, role FROM users ORDER BY id DESC");
?>

<div class="max-w-6xl mx-auto px-6 fade-in">
    <h2 class="text-3xl font-bold mb-4">Manage Users</h2>

    <div class="grid md:grid-cols-2 gap-4">
        <?php while ($u = mysqli_fetch_assoc($users)) { ?>
            <div class="glass-card p-4 flex justify-between items-center">
                <div>
                    <div class="font-semibold text-xl"><?= htmlspecialchars($u['name']) ?></div>
                    <div class="text-gray-300 text-sm"><?= htmlspecialchars($u['email']) ?> — <b><?= htmlspecialchars($u['role']) ?></b></div>
                </div>
                <div class="flex gap-2">
                    <form method="POST" style="display:inline-block">
                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                        <select name="role" class="p-2 rounded-l bg-white text-black">
                            <option value="participant" <?= $u['role']=='participant'?'selected':'' ?>>Participant</option>
                            <option value="organizer" <?= $u['role']=='organizer'?'selected':'' ?>>Organizer</option>
                            <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
                        </select>
                        <button name="change_role" class="bg-yellow-500 hover:bg-yellow-400 px-3 py-2 rounded-r">Change</button>
                    </form>

                    <form method="POST" onsubmit="return confirm('Delete user and related registrations?');">
                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                        <button name="delete" class="bg-red-600 hover:bg-red-500 px-3 py-2 rounded">Delete</button>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

<?php include "../footer.php"; ?>
