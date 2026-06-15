<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard/dashboard.php");
    exit();
}

require_once '../config/db.php';

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Vulnerable modification: Trimming is fine, but we no longer sanitize or filter
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {

        $error = "Please enter email and password.";

    } else {
        try {
            // VULNERABLE: Direct string concatenation and checking password in plaintext.
            // This allows payloads like: admin@ems.com' -- 
            // Or a classic bypass: admin@ems.com' OR '1'='1
            $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
            
            // Using query() instead of prepare() executes the raw string directly
            $stmt = $pdo->query($query);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Vulnerable modification: Session is granted directly if the query returns a row,
                // bypassing the native PHP password_verify() step.
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];

                header("Location: ../dashboard/dashboard.php");
                exit();

            } else {
                $error = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            // Optional CTF feature: Displaying database errors helps players construct payloads (Error-Based SQLi)
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee EMS - Login Challenge</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-950 min-h-screen flex items-center justify-center overflow-hidden">

<div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950"></div>

<div class="absolute inset-0 opacity-20">
    <div class="h-full w-full bg-[linear-gradient(rgba(0,255,255,0.1)_1px,transparent_1px),linear-gradient(90deg,rgba(0,255,255,0.1)_1px,transparent_1px)] bg-[size:40px_40px]"></div>
</div>

<div class="relative z-10 w-full max-w-md px-4">

    <div class="bg-slate-900 border border-cyan-500/30 rounded-2xl shadow-2xl shadow-cyan-500/20 p-8">

        <div class="text-center mb-8">
            <div class="w-24 h-24 mx-auto rounded-full bg-cyan-500/10 border border-cyan-500 flex items-center justify-center mb-4">
                <i class="fas fa-shield-halved text-cyan-400 text-5xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-cyan-400">Employee EMS</h1>
            <p class="text-gray-400 mt-2">Challenge Portal: Gain Entry</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-900/30 border border-red-500 text-red-300 p-3 rounded-lg mb-5 break-all">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-5">
                <label class="block text-cyan-300 mb-2">Email Address</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-cyan-400"></i>
                    <input
                        type="text" 
                        name="email"
                        required
                        value="<?php echo htmlspecialchars($email); ?>"
                        placeholder="Enter your email"
                        class="w-full bg-slate-800 border border-cyan-500/20 text-white rounded-lg pl-12 pr-4 py-3 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-cyan-300 mb-2">Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-cyan-400"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Enter your password"
                        class="w-full bg-slate-800 border border-cyan-500/20 text-white rounded-lg pl-12 pr-12 py-3 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-0 top-0 h-full px-4 text-cyan-400 hover:text-cyan-300">
                        <i id="eye" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button
                type="submit"
                class="w-full bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold py-3 rounded-lg transition duration-300 shadow-lg shadow-cyan-500/20">
                <i class="fas fa-right-to-bracket mr-2"></i> LOGIN
            </button>

        </form>

        <div class="mt-6 text-center">
            <p class="text-gray-400">Don't have an account?</p>
            <a href="register.php" class="text-cyan-400 hover:text-cyan-300 font-semibold">Create Account</a>
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const eye = document.getElementById("eye");

    if (password.type === "password") {
        password.type = "text";
        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");
    } else {
        password.type = "password";
        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");
    }
}
</script>

</body>
</html>