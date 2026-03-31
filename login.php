
<?php
$page_title = "Login – AIvents Neo";
include "header.php";
include "database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);
    $error = '';
    if ($email === '' || $pass === '') {
        $error = "Email and password are required.";
    } else {
        $pass = md5($pass);
        $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass'");
        if (mysqli_num_rows($q) == 1) {
            $_SESSION['user'] = mysqli_fetch_assoc($q);
            if ($_SESSION['user']['role'] == "organizer") {
                header("Location: organizer/organizer-dashboard.php");
            } else {
                header("Location: index.php"); // Redirect participant to all events
            }
            exit;
        } else {
            $error = "Invalid email or password";
        }
    }
}
?>

<div class="max-w-lg mx-auto px-6 bg-white/10 backdrop-blur-lg p-8 rounded-xl shadow-xl">

    <h2 class="text-3xl mb-6 font-bold">Login</h2>

    <?php if (!empty($error)) { ?>
        <p class="text-red-300 mb-4"><?= $error ?></p>
    <?php } ?>


    <form method="POST" autocomplete="off">
        <input type="email" name="email" placeholder="Email"
               class="w-full p-3 mb-4 rounded-lg text-black" required>
        <input type="password" name="password" placeholder="Password"
               class="w-full p-3 mb-4 rounded-lg text-black" required minlength="4">
        <button name="login" class="btn-primary w-full">
            Login
        </button>
    </form>

    <p class="text-center mt-4">Don't have an account?
        <a href="register.php" class="text-blue-300">Register</a>
    </p>

</div>

<?php include "footer.php"; ?>
