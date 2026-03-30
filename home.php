<?php

require_once 'auth.php';
requireLogin();

$username = currentUsername();
$role     = currentRole();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Outfit for the Day - Home</title>
    <link rel="stylesheet"
          href="https://www.w3schools.com/w3css/4/w3.css">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Montserrat', Arial, sans-serif;
        }

        
        .home-layout {
            display: flex;
            min-height: 100vh;
        }

        
        .home-left {
            flex: 1;
            background-image: url('fashion_box.jpg'); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .home-right {
            flex: 1;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .home-content {
            max-width: 420px;
            width: 100%;
            text-align: center;
        }

        .brand-name {
            font-size: 22px;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 30px;
            color: #333;
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            font-size: 14px;
            color: #555;
            margin-bottom: 30px;
        }

        .btn-primary {
            background-color: #000 !important;
            color: #fff !important;
        }

        .btn-primary:hover {
            background-color: #333 !important;
        }

        .btn-secondary {
            background-color: #f2f2f2 !important;
            color: #111 !important;
        }

        .btn-secondary:hover {
            background-color: #e4e4e4 !important;
        }

        @media (max-width: 900px) {
            .home-layout {
                flex-direction: column;
            }
            .home-left {
                height: 40vh;
            }
        }
    </style>
</head>
<body>

<div class="home-layout">

    
    <div class="home-left"></div>

    
    <div class="home-right">
        <div class="home-content">

            <div class="brand-name">Your Outfit for the Day</div>

            <div class="welcome-title">Welcome <?php echo htmlspecialchars($username); ?>!</div>
            <p class="welcome-subtitle">
                Manage your monthly fashion subscription.
                Update, preview, or view your upcoming outfits!
            </p>

            <p>
                <a href="subscribe.php"
                   class="w3-button w3-block btn-primary w3-padding">
                    Choose Subscription
                </a>
            </p>

            <p>
                <a href="my_subscription.php"
                   class="w3-button w3-block btn-secondary w3-padding">
                    View My Subscription
                </a>
            </p>

            <?php if ($role === 'admin'): ?>
            <div class="w3-margin-top">
                <p><strong>Admin tools</strong></p>
                <a href="admin_plans.php"
                   class="w3-button w3-small w3-dark-grey w3-padding-small">
                    Manage Subscription Plans
                </a>
            </div>
            <?php endif; ?>

            <div class="w3-margin-top w3-small">
                <a href="logout.php" style="color:#888;">Logout</a>
            </div>

        </div>
    </div>

</div>

</body>
</html>

