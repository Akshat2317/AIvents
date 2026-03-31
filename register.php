<?php
$page_title = "Register – AIvents Neo";
include "header.php";
include "database/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);
    $role = $_POST['role'];
    $error = '';

    // Validate all fields are not empty
    if ($name === '' || $email === '' || $pass === '' || $role === '') {
        $error = "All fields are required.";
    }
    // Validate email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    // Validate password is not empty and meets minimum length
    elseif (strlen($pass) < 6) {
        $error = "Password must be at least 6 characters long.";
    }
    // Check if email already exists
    else {
        $email_escaped = mysqli_real_escape_string($conn, $email);
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email_escaped'");
        if (mysqli_num_rows($check_email) > 0) {
            $error = "Email address already registered.";
        } else {
            $name_escaped = mysqli_real_escape_string($conn, $name);
            $pass_hashed = md5($pass);
            $result = mysqli_query($conn, "INSERT INTO users(name,email,password,role) VALUES('$name_escaped','$email_escaped','$pass_hashed','$role')");
            if ($result) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<div class="max-w-lg mx-auto px-6 bg-white/10 backdrop-blur-lg p-8 rounded-xl shadow-xl">

    <h2 class="text-3xl mb-6 font-bold">Create an Account</h2>


    <?php if (!empty($error)) { ?>
        <p class="text-red-300 mb-4"><?= $error ?></p>
    <?php } ?>

    <form method="POST" autocomplete="off">
        <input type="text" name="name" placeholder="Full Name"
               class="w-full p-3 mb-4 rounded-lg text-black" required>
        <input type="email" name="email" placeholder="Email"
               class="w-full p-3 mb-4 rounded-lg text-black" required>
        <input type="password" name="password" placeholder="Password"
               class="w-full p-3 mb-4 rounded-lg text-black" required minlength="4">
        <select name="role" class="w-full p-3 mb-4 rounded-lg text-black" required>
            <option value="">Select Role</option>
            <option value="participant">Participant</option>
            <option value="organizer">Organizer</option>
        </select>
        <button name="submit" class="btn-primary w-full">
            Register
        </button>
    </form>

</div>

<?php include "footer.php"; ?>
