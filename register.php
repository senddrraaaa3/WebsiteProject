<?php
require_once 'auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
        $error = 'Username must be 3-20 characters, letters/numbers/underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT id FROM registration WHERE username = :u");
        $stmt->execute([':u' => $username]);

        if ($stmt->fetch()) {
            $error = 'Username already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare(
                "INSERT INTO registration (username, password, role)
                 VALUES (:u, :p, 'user')"
            );
            $stmt->execute([':u' => $username, ':p' => $hash]);
            $success = 'Registration successful! You can log in.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Outfit for the Day - Register</title>
    <link rel="stylesheet"
          href="https://www.w3schools.com/w3css/4/w3.css">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #ffffff;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .btn-red {
            background-color: #b30000 !important;
            color: white !important;
        }
        .btn-red:hover {
            background-color: #e60000 !important;
        }
        .brand-title {
            font-weight: 600;
            letter-spacing: 1px;
            color: #b30000;
        }
    </style>
</head>

<body class="w3-display-container" style="height:100vh;">

<div class="w3-display-middle w3-card w3-padding w3-light-grey" style="width:400px;">
    <h3 class="w3-center brand-title">Your Outfit for the Day</h3>
    <h4 class="w3-center">Create Account</h4>

    <?php if ($error): ?>
        <div class="w3-panel w3-red w3-center"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="w3-panel w3-green w3-center"><?= htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>Username</label>
            <input class="w3-input w3-border" type="text" name="username" required>
        </p>
        <p>
            <label>Password</label>
            <input class="w3-input w3-border" type="password" name="password" required>
        </p>
        <p>
            <label>Confirm Password</label>
            <input class="w3-input w3-border" type="password" name="confirm" required>
        </p>

        <button class="w3-button btn-red w3-block">Register</button>

        <p class="w3-center">
            Already registered?
            <a href="login.php" style="color:#b30000;">Login</a>
        </p>
    </form>
</div>

</body>
</html>
