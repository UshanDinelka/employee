<?php
session_start();

require_once '../config/db.php';

$message = "";
$error = "";

$fullname = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if (empty($fullname) || empty($email) || empty($password) || empty($confirmPassword)) {

        $error = "Please fill all fields.";

    } elseif (!preg_match("/^[A-Za-z\s]{2,100}$/", $fullname)) {

        $error = "Full Name must contain only letters and spaces.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 characters long.";

    } elseif (
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[\W]/', $password)
    ) {

        $error = "Password must contain uppercase, lowercase, number and special character.";

    } elseif ($password !== $confirmPassword) {

        $error = "Passwords do not match.";

    } else {

        $checkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $checkUser->execute([$email]);

        if ($checkUser->fetch()) {

            $error = "Email already registered.";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (fullname, email, password)
                 VALUES (?, ?, ?)"
            );

            if ($stmt->execute([$fullname, $email, $hashedPassword])) {

                $message = "Registration successful! You can now login.";

                $fullname = "";
                $email = "";

            } else {

                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee EMS - Create Account</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-950 min-h-screen flex items-center justify-center overflow-hidden">

    <!-- Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950"></div>

    <!-- Grid -->
    <div class="absolute inset-0 opacity-20">
        <div class="h-full w-full bg-[linear-gradient(rgba(0,255,255,0.08)_1px,transparent_1px),linear-gradient(90deg,rgba(0,255,255,0.08)_1px,transparent_1px)] bg-[size:40px_40px]"></div>
    </div>

    <!-- Register Card -->
    <div class="relative z-10 w-full max-w-lg px-4">

        <div class="bg-slate-900 border border-cyan-500/30 rounded-2xl shadow-2xl shadow-cyan-500/20 p-8">

            <!-- Logo -->
            <div class="text-center mb-8">

                <div class="w-24 h-24 mx-auto rounded-full bg-cyan-500/10 border border-cyan-500 flex items-center justify-center mb-4">

                    <i class="fas fa-user-shield text-cyan-400 text-5xl"></i>

                </div>

                <h1 class="text-3xl font-bold text-cyan-400">
                    Create Account
                </h1>

                <p class="text-gray-400 mt-2">
                    Employee Management System
                </p>

            </div>

            <!-- Success Message -->
            <?php if (!empty($message)): ?>
                <div class="bg-green-900/30 border border-green-500 text-green-300 p-3 rounded-lg mb-4">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="bg-red-900/30 border border-red-500 text-red-300 p-3 rounded-lg mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <!-- Full Name -->
                <div class="mb-4">

                    <label class="block text-cyan-300 mb-2">
                        Full Name
                    </label>

                    <div class="relative">

                        <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-cyan-400"></i>

                        <input
                            type="text"
                            name="fullname"
                            required
                            minlength="2"
                            maxlength="100"
                            pattern="[A-Za-z ]+"
                            title="Only letters and spaces are allowed"
                            value="<?php echo isset($fullname) ? htmlspecialchars($fullname) : ''; ?>"
                            placeholder="Enter your full name"
                            class="w-full bg-slate-800 border border-cyan-500/20 text-white rounded-lg pl-12 pr-4 py-3 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">

                    </div>

                </div>

                <!-- Email -->
                <div class="mb-4">

                    <label class="block text-cyan-300 mb-2">
                        Email Address
                    </label>

                    <div class="relative">

                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-cyan-400"></i>

                        <input
                            type="email"
                            name="email"
                            required
                            value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                            placeholder="Enter your email"
                            class="w-full bg-slate-800 border border-cyan-500/20 text-white rounded-lg pl-12 pr-4 py-3 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">

                    </div>

                </div>

                <!-- Password -->
                <div class="mb-4">

                    <label class="block text-cyan-300 mb-2">
                        Password
                    </label>

                    <div class="relative">

                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-cyan-400"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            placeholder="Enter your password"
                            class="w-full bg-slate-800 border border-cyan-500/20 text-white rounded-lg pl-12 pr-12 py-3 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">

                        <button
                            type="button"
                            onclick="togglePassword('password','eye1')"
                            class="absolute right-0 top-0 h-full px-4 text-cyan-400 hover:text-cyan-300">

                            <i id="eye1" class="fa-solid fa-eye"></i>

                        </button>

                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        Must contain uppercase, lowercase, number and special character.
                    </p>

                </div>

                <!-- Confirm Password -->
                <div class="mb-6">

                    <label class="block text-cyan-300 mb-2">
                        Confirm Password
                    </label>

                    <div class="relative">

                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-cyan-400"></i>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            required
                            placeholder="Confirm your password"
                            class="w-full bg-slate-800 border border-cyan-500/20 text-white rounded-lg pl-12 pr-12 py-3 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">

                        <button
                            type="button"
                            onclick="togglePassword('confirm_password','eye2')"
                            class="absolute right-0 top-0 h-full px-4 text-cyan-400 hover:text-cyan-300">

                            <i id="eye2" class="fa-solid fa-eye"></i>

                        </button>

                    </div>

                </div>

                <button
                    type="submit"
                    class="w-full bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold py-3 rounded-lg transition duration-300 shadow-lg shadow-cyan-500/20">

                    <i class="fas fa-user-plus mr-2"></i>
                    CREATE ACCOUNT

                </button>

            </form>

            <div class="mt-6 text-center">

                <p class="text-gray-400">
                    Already have an account?
                </p>

                <a href="login.php"
                   class="text-cyan-400 hover:text-cyan-300 font-semibold">

                    Login Here

                </a>

            </div>

        </div>

    </div>

<script>
function togglePassword(fieldId, eyeId) {

    const field = document.getElementById(fieldId);
    const eye = document.getElementById(eyeId);

    if (field.type === "password") {
        field.type = "text";
        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");
    } else {
        field.type = "password";
        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");
    }
}
</script>

</body>
</html>