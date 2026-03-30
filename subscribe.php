<?php
require_once 'auth.php';
requireLogin();

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    header('Location: login.php');
    exit();
}

$error       = '';
$success     = '';
$currentPlan = null;

$plans = [
    'Essentials Box'     => 39.99,
    'Trendsetter Box'    => 59.99,
    'Luxe Night Out Box' => 89.99
];

try {
    $pdo = getPDO();

    $stmt = $pdo->prepare("
        SELECT plan_name
        FROM subscriptions
        WHERE user_id = :uid
        LIMIT 1
    ");
    $stmt->execute([':uid' => $userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $currentPlan = $row['plan_name'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $selected = $_POST['plan'] ?? '';

        if (!isset($plans[$selected])) {
            $error = 'Please choose a valid subscription plan.';
        } else {
            $price = $plans[$selected];

            $stmt = $pdo->prepare("DELETE FROM subscriptions WHERE user_id = :uid");
            $stmt->execute([':uid' => $userId]);

            $stmt = $pdo->prepare("
                INSERT INTO subscriptions (user_id, plan_name, price)
                VALUES (:uid, :plan, :price)
            ");
            $stmt->execute([
                ':uid'   => $userId,
                ':plan'  => $selected,
                ':price' => $price
            ]);

            $currentPlan = $selected;
            $success = "Your subscription has been set to: $selected.";
        }
    }

} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Choose Subscription - Your Outfit for the Day</title>
    <link rel="stylesheet"
          href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Montserrat', Arial, sans-serif;
            background-color: #fafafa;
        }

        .brand-header {
            background-color: #ff4f81;
            color: #fff;
            padding: 15px 30px;
        }

        .brand-header h2 {
            margin: 0;
        }

        .plan-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }

        .plan-card {
            flex: 1 1 260px;
        }

        .price-tag {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .badge-current {
            display: inline-block;
            padding: 3px 8px;
            font-size: 11px;
            border-radius: 999px;
            background-color: #0b7a34;
            color: #fff;
            margin-left: 5px;
        }

        .btn-main {
            background-color: #000 !important;
            color: #fff !important;
        }

        .btn-main:hover {
            background-color: #333 !important;
        }

        .masonry {
            column-count: 3;
            column-gap: 15px;
            margin-top: 30px;
        }

        .masonry img {
            width: 100%;
            margin-bottom: 15px;
            border-radius: 15px;
        }

        @media (max-width: 800px) {
            .plan-grid {
                flex-direction: column;
            }
            .masonry {
                column-count: 1;
            }
        }
    </style>
</head>
<body class="w3-container">

<header class="brand-header">
    <h2>Your Outfit for the Day</h2>
</header>

<main class="w3-content" style="max-width:1000px; margin-top:20px;">
    <h3>Choose Your Subscription</h3>
    <p>Select one of the monthly boxes below. You can change your plan at any time.</p>

    <?php if ($error): ?>
        <div class="w3-panel w3-red"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="w3-panel w3-green"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="plan-grid">

            <div class="w3-card w3-padding plan-card">
                <h4>
                    Essentials Box
                    <?php if ($currentPlan === 'Essentials Box'): ?>
                        <span class="badge-current">Current</span>
                    <?php endif; ?>
                </h4>
                <p>Mix &amp; match basics you can wear every day.</p>
                <p class="price-tag">$39.99 / month</p>
                <button class="w3-button btn-main w3-block"
                        name="plan" value="Essentials Box">
                    Choose Essentials
                </button>
            </div>

            <div class="w3-card w3-padding plan-card">
                <h4>
                    Trendsetter Box
                    <?php if ($currentPlan === 'Trendsetter Box'): ?>
                        <span class="badge-current">Current</span>
                    <?php endif; ?>
                </h4>
                <p>Bold, trending outfits for making a statement.</p>
                <p class="price-tag">$59.99 / month</p>
                <button class="w3-button btn-main w3-block"
                        name="plan" value="Trendsetter Box">
                    Choose Trendsetter
                </button>
            </div>

            <div class="w3-card w3-padding plan-card">
                <h4>
                    Luxe Night Out Box
                    <?php if ($currentPlan === 'Luxe Night Out Box'): ?>
                        <span class="badge-current">Current</span>
                    <?php endif; ?>
                </h4>
                <p>Glam styles and accessories for nights out.</p>
                <p class="price-tag">$89.99 / month</p>
                <button class="w3-button btn-main w3-block"
                        name="plan" value="Luxe Night Out Box">
                    Choose Luxe
                </button>
            </div>

        </div>
    </form>

    <section class="w3-margin-top">
        <div class="masonry">
            <img src="photo1.jpg" alt="Inspo 1">
            <img src="photo3.jpeg" alt="Inspo 2">
            <img src="photo2.jpeg" alt="Inspo 3">
        </div>
    </section>

    <p class="w3-margin-top">
        <a href="home.php" class="w3-button w3-light-grey">Back to Home</a>
        <a href="my_subscription.php" class="w3-button w3-white w3-border">View My Subscription</a>
    </p>
</main>

</body>
</html>
