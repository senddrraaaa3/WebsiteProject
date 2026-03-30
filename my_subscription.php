<?php
require_once 'auth.php';
requireLogin();

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    header('Location: login.php');
    exit();
}

$subscription = null;
$error = '';

$planDetails = [
    'Essentials Box' => 'Everyday basics you can mix, match, and layer.',
    'Trendsetter Box' => 'On-trend pieces to refresh your wardrobe monthly.',
    'Luxe Night Out Box' => 'Elevated looks and accessories for going out.'
];

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare("
        SELECT plan_name, price, created_at
        FROM subscriptions
        WHERE user_id = :uid
        LIMIT 1
    ");
    $stmt->execute([':uid' => $userId]);
    $subscription = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Subscription - Your Outfit for the Day</title>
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
            background-color: #ffccd5;
            color: #fff;
            padding: 15px 30px;
        }
        .brand-header h2 {
            margin: 0;
        }
        .sub-card {
            max-width: 700px;
            margin: 30px auto;
        }
        .sub-layout {
            display: flex;
            flex-wrap: wrap;
        }
        .sub-image {
            flex: 1 1 40%;
        }
        .sub-image img {
            width: 100%;
            display: block;
            border-radius: 6px 0 0 6px;
        }
        .sub-info {
            flex: 1 1 60%;
        }
        .price-tag {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .date-text {
            font-size: 12px;
            color: #666;
        }
        @media (max-width: 800px) {
            .sub-layout { flex-direction: column; }
            .sub-image img { border-radius: 6px 6px 0 0; }
        }
    </style>
</head>
<body class="w3-container">

<header class="brand-header">
    <h2>Your Outfit for the Day</h2>
</header>

<main>

    <?php if ($error): ?>
        <div class="w3-panel w3-red w3-margin">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($subscription): ?>
        <div class="w3-card w3-white sub-card">
            <div class="sub-layout">
                <div class="sub-image">
                    <img src="fashion_box.jpg" alt="Subscription box">
                </div>
                <div class="sub-info w3-padding">
                    <h3>Your Current Subscription</h3>
                    <p><strong>Plan:</strong> <?php echo htmlspecialchars($subscription['plan_name']); ?></p>
                    <p class="price-tag">
                        $<?php echo htmlspecialchars($subscription['price']); ?> / month
                    </p>
                    <p>
                        <?php
                        $planName = $subscription['plan_name'];
                        echo htmlspecialchars($planDetails[$planName] ?? 'Your selected monthly box.');
                        ?>
                    </p>
                    <p class="date-text">
                        Started on:
                        <?php echo htmlspecialchars(date('F j, Y', strtotime($subscription['created_at']))); ?>
                    </p>

                    <p class="w3-margin-top">
                        <a href="subscribe.php" class="w3-button w3-black">Change Plan</a>
                        <a href="home.php" class="w3-button w3-light-grey">Back to Home</a>
                    </p>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="w3-card w3-padding w3-white sub-card">
            <h3>No Subscription Yet</h3>
            <p>You haven’t selected a subscription box yet.</p>
            <p>
                <a href="subscribe.php" class="w3-button w3-black">Choose a Subscription</a>
                <a href="home.php" class="w3-button w3-light-grey">Back to Home</a>
            </p>
        </div>
    <?php endif; ?>

</main>

</body>
</html>
