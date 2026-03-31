<?php
if (!isset($page_title)) {
    $page_title = "AIvents";
}
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Detect base directory (e.g. "/AIventsNeo - Copy") so assets work from any subfolder
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$segments   = explode('/', trim($scriptName, '/'));
$baseDir    = '/' . ($segments[0] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title ?></title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Custom Gradient Settings -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary1: "#6a00f4",
                        primary2: "#007bff",
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="<?= $baseDir ?>/assets/style.css">
</head>

<body class="min-h-screen text-white" style="background: radial-gradient(circle at top, #0f172a 0%, #020617 55%, #000 100%);">

<!-- NAVBAR -->
<nav class="backdrop-blur-xl bg-slate-900/70 border-b border-slate-700/70 fixed w-full top-0 left-0 z-50 shadow-lg">
    <div class="max-w-6xl mx-auto px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-yellow-400 via-indigo-400 to-blue-500 flex items-center justify-center text-slate-950 font-extrabold text-xl shadow-lg">
                A
            </div>
            <div class="leading-tight">
                <div class="text-lg font-semibold tracking-wide">AIvents Neo</div>
                <div class="text-[11px] uppercase tracking-[0.18em] text-slate-400">Virtual Event Suite</div>
            </div>
        </div>

        <ul class="flex gap-6 text-sm items-center">
            <li><a href="<?= $baseDir ?>/index.php" class="text-slate-200 hover:text-yellow-300 transition-colors">Home</a></li>
            <li><a href="<?= $baseDir ?>/participant/participation.php" class="text-slate-200 hover:text-yellow-300 transition-colors">Participation</a></li>
            <?php if (isset($_SESSION['user'])) {
                $user = $_SESSION['user'];
                if ($user['role'] === 'participant') { ?>
                    <li><a href="<?= $baseDir ?>/participant/participant-dashboard.php" class="text-slate-200 hover:text-yellow-300 transition-colors">Dashboard</a></li>
                    <li class="text-xs text-slate-300">👤 <?= htmlspecialchars($user['name']) ?> (Participant)</li>
                    <li><a href="<?= $baseDir ?>/logout.php" class="text-red-300 hover:text-red-200 transition-colors">Logout</a></li>
                <?php } else if ($user['role'] === 'organizer') { ?>
                    <li><a href="<?= $baseDir ?>/organizer/organizer-dashboard.php" class="text-slate-200 hover:text-yellow-300 transition-colors">Organizer</a></li>
                    <li class="text-xs text-slate-300">👤 <?= htmlspecialchars($user['name']) ?> (Organizer)</li>
                    <li><a href="<?= $baseDir ?>/logout.php" class="text-red-300 hover:text-red-200 transition-colors">Logout</a></li>
                <?php } else if ($user['role'] === 'admin') { ?>
                    <li><a href="<?= $baseDir ?>/admin/index.php" class="text-slate-200 hover:text-yellow-300 transition-colors">Admin</a></li>
                    <li class="text-xs text-yellow-200">👑 <?= htmlspecialchars($user['name']) ?> (Admin)</li>
                    <li><a href="<?= $baseDir ?>/logout.php" class="text-red-300 hover:text-red-200 transition-colors">Logout</a></li>
                <?php }
            } else { ?>
                <li><a href="<?= $baseDir ?>/organizer/organizer-dashboard.php" class="text-slate-200 hover:text-yellow-300 transition-colors">Organizer</a></li>
                <li><a href="<?= $baseDir ?>/login.php" class="text-slate-200 hover:text-yellow-300 transition-colors">Login</a></li>
            <?php } ?>
        </ul>
    </div>
</nav>

<!-- SPACER -->
<div class="h-20"></div>

