<?php
session_start();

require_once '../config/db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

$success = "";
$error = "";

// Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);

    if (!preg_match("/^[A-Za-z\s]{2,100}$/", $fullname)) {

        $error = "Full Name can only contain letters and spaces.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $check = $pdo->prepare(
            "SELECT id FROM users
             WHERE email = ? AND id != ?"
        );

        $check->execute([$email, $userId]);

        if ($check->fetch()) {

            $error = "Email already exists.";

        } else {

            $update = $pdo->prepare(
                "UPDATE users
                 SET fullname = ?, email = ?
                 WHERE id = ?"
            );

            if ($update->execute([$fullname, $email, $userId])) {

                $_SESSION['fullname'] = $fullname;

                $success = "Profile updated successfully.";

                $stmt = $pdo->prepare(
                    "SELECT * FROM users WHERE id = ?"
                );

                $stmt->execute([$userId]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

            } else {

                $error = "Failed to update profile.";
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

<title>Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-950 min-h-screen">

<!-- Navbar -->

<nav class="bg-slate-900 border-b border-cyan-500/30 shadow-lg">

```
<div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

    <div class="flex items-center gap-3">

        <i class="fas fa-shield-halved text-cyan-400 text-2xl"></i>

        <h1 class="text-cyan-400 text-xl font-bold">
            Employee EMS
        </h1>

    </div>

    <div class="flex items-center gap-4">

        <span class="text-gray-300">
            Welcome,
            <span class="text-cyan-400 font-semibold">
                <?php echo htmlspecialchars($user['fullname']); ?>
            </span>
        </span>

        <a href="../auth/logout.php"
   class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">

    <i class="fas fa-right-from-bracket mr-2"></i>
    Logout

        </a>

    </div>

</div>
```

</nav>

<!-- Main Content -->

<div class="max-w-6xl mx-auto p-6">

```
<!-- Messages -->
<?php if(!empty($success)): ?>
    <div class="bg-green-900/40 border border-green-500 text-green-300 p-4 rounded-lg mb-6">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<?php if(!empty($error)): ?>
    <div class="bg-red-900/40 border border-red-500 text-red-300 p-4 rounded-lg mb-6">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="grid md:grid-cols-3 gap-6 mb-8">

    <div class="bg-slate-900 border border-cyan-500/20 rounded-xl p-6">
        <i class="fas fa-user text-cyan-400 text-3xl mb-3"></i>
        <h3 class="text-gray-400">User ID</h3>
        <p class="text-white text-2xl font-bold">
            <?php echo $user['id']; ?>
        </p>
    </div>

    <div class="bg-slate-900 border border-cyan-500/20 rounded-xl p-6">
        <i class="fas fa-envelope text-cyan-400 text-3xl mb-3"></i>
        <h3 class="text-gray-400">Email</h3>
        <p class="text-white font-semibold break-all">
            <?php echo htmlspecialchars($user['email']); ?>
        </p>
    </div>

    <div class="bg-slate-900 border border-cyan-500/20 rounded-xl p-6">
        <i class="fas fa-circle-check text-cyan-400 text-3xl mb-3"></i>
        <h3 class="text-gray-400">Status</h3>
        <p class="text-green-400 font-bold">
            Active
        </p>
    </div>

</div>

<!-- Profile Section -->
<div class="grid md:grid-cols-2 gap-6">

    <!-- Edit Profile -->
    <div class="bg-slate-900 border border-cyan-500/20 rounded-xl p-6">

        <h2 class="text-cyan-400 text-xl font-bold mb-6">
            Edit Profile
        </h2>

        <form method="POST">

            <div class="mb-4">

                <label class="block text-gray-300 mb-2">
                    Full Name
                </label>

                <input
                    type="text"
                    name="fullname"
                    value="<?php echo htmlspecialchars($user['fullname']); ?>"
                    required
                    class="w-full bg-slate-800 border border-cyan-500/20 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-cyan-400">

            </div>

            <div class="mb-6">

                <label class="block text-gray-300 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($user['email']); ?>"
                    required
                    class="w-full bg-slate-800 border border-cyan-500/20 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-cyan-400">

            </div>

            <button
                type="submit"
                class="bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold px-6 py-3 rounded-lg">

                <i class="fas fa-floppy-disk mr-2"></i>
                Update Profile

            </button>

        </form>

    </div>

    <!-- Account Information -->
    <div class="bg-slate-900 border border-cyan-500/20 rounded-xl p-6">

        <h2 class="text-cyan-400 text-xl font-bold mb-6">
            Account Information
        </h2>

        <div class="space-y-4 text-gray-300">

            <div>
                <p class="text-gray-500">User ID</p>
                <p><?php echo $user['id']; ?></p>
            </div>

            <div>
                <p class="text-gray-500">Full Name</p>
                <p><?php echo htmlspecialchars($user['fullname']); ?></p>
            </div>

            <div>
                <p class="text-gray-500">Email Address</p>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>

            <div>
                <p class="text-gray-500">Registered On</p>
                <p><?php echo htmlspecialchars($user['created_at']); ?></p>
            </div>

        </div>

    </div>

</div>
```

</div>

</body>
</html>
