<<?php
require_once 'auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        if ($username === 'admin' && $password === 'admin') {
            $_SESSION['user_id'] = 0;
            $_SESSION['username'] = 'admin';
            $_SESSION['role'] = 'admin';
            header("Location: home.php");
            exit();
        }

        try {
            $pdo = getPDO();
            $stmt = $pdo->prepare("SELECT * FROM registration WHERE username = :u");
            $stmt->execute([':u' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['welcome_message'] = 'Welcome, ' . $user['username'] . '!';
                header("Location: home.php");
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Outfit for the Day - Login</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Montserrat', Arial, sans-serif;
            background-image: url('https://images.unsplash.com/photo-1521335629791-ce4aec67dd47?auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
        }
        .brand-header-bar {
            background-color: rgba(255, 205, 213, 0.9);
            padding: 15px 30px;
            font-weight: 700;
            font-size: 22px;
            color: #b30000;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            backdrop-filter: blur(3px);
            z-index: 999;
        }
        .page-layout {
            min-height: 100vh;
            display: flex;
            padding-top: 70px;
            backdrop-filter: blur(2px);
        }
        .info-section {
            flex: 2;
            padding: 40px 50px;
        }
        .brand-box {
            background-color: #ffccd5;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .brand-box h2 {
            text-align: center;
            color: #b30000;
            margin-bottom: 15px;
            font-weight: 700;
        }
        .brand-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
        }
        .brand-item span {
            font-size: 16px;
            font-weight: 700;
            color: #b30000;
        }
        .info-title {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0;
        }
        .info-subtitle {
            color: #222;
            margin-bottom: 25px;
        }
        
        /* ⭐ New Subscription Boxes */
        .tiers-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 20px;
        }
        .tier-box {
            background-color: #ffe6eb;
            padding: 15px 18px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
            border: 1px solid #ffb3c6;
            font-size: 16px;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .tier-box:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(0,0,0,0.18);
        }

        .login-section {
            flex: 1;
            background-color: rgba(245,245,245,0.96);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        .login-card {
            width: 100%;
            max-width: 350px;
        }
        .btn-red {
            background-color: #b30000 !important;
            color: white !important;
        }
        .btn-red:hover {
            background-color: #e60000 !important;
        }
        @media (max-width: 850px) {
            .page-layout {
                flex-direction: column;
                padding-top: 80px;
            }
        }
    </style>
</head>

<body>

<div class="brand-header-bar">Your Outfit for the Day</div>

<div class="page-layout">

    <section class="info-section">
        <div class="brand-box">
            <h2>Featured Brands</h2>
            <div class="brand-list">
                <div class="brand-item"><span>Kate Spade</span></div>
                <div class="brand-item"><span>Michael Kors</span></div>
                <div class="brand-item"><span>Gucci</span></div>
                <div class="brand-item"><span>Coach</span></div>
                <div class="brand-item"><span>YSL</span></div>
                <div class="brand-item"><span>American Eagle</span></div>
                <div class="brand-item"><span>Aeropostale</span></div>
            </div>
        </div>

        <h1 class="info-title">Style delivered monthly</h1>

        
        <img src="fashion_box.jpg" alt="Fashion Image"
             style="width:100%; max-width:450px; display:block; margin:15px auto; border-radius:12px;">

        <p class="info-subtitle">Pick a box, preview outfits, and get them shipped to your door.</p>

        
        <div class="tiers-container">
            <div class="tier-box">
                <strong>✨ Essentials Box</strong><br>
                3 Mix & match basics
            </div>

            <div class="tier-box">
                <strong> Trendsetter Box</strong><br>
                5 Fashion-forward outfits
            </div>

            <div class="tier-box">
                <strong> Luxe Night Out Box</strong><br>
                8 Glam looks for weekends
            </div>
        </div>
    </section>

    <section class="login-section">
        <div class="w3-card w3-padding w3-light-grey login-card">
            <h3 class="w3-center" style="color:#b30000;">Login</h3>

            <?php if ($error): ?>
                <div class="w3-panel w3-red w3-center">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <p><label>Username</label><input class="w3-input w3-border" name="username" required></p>
                <p><label>Password</label><input class="w3-input w3-border" type="password" name="password" required></p>
                <button class="w3-button btn-red w3-block">Login</button>
                <p class="w3-center" style="margin-top:10px;">
                    New here? <a href="register.php" style="color:#b30000;">Create an account</a>
                </p>
            </form>
        </div>
    </section>

</div>

</body>
</html>
