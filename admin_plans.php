<?php
require_once 'auth.php';
requireLogin();

$username = currentUsername();
$role     = currentRole();

if ($role !== 'admin') {
    header('Location: home.php');
    exit();
}

$error = '';
$data  = [];

try {
    $pdo = getPDO();
    $stmt = $pdo->query("
        SELECT
            r.id AS user_id,
            r.username,
            r.role,
            s.plan_name,
            s.price,
            s.created_at
        FROM registration r
        LEFT JOIN subscriptions s
            ON r.id = s.user_id
        ORDER BY r.username ASC
    ");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin All Subscriptions</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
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
            background-color: #0b7a34;
            color: #fff;
            padding: 15px 30px;
        }
        .brand-header h2 {
            margin: 0;
        }
        .admin-wrapper {
            max-width: 1000px;
            margin: 20px auto;
        }
        .role-badge {
            padding: 2px 6px;
            border-radius: 999px;
            font-size: 11px;
        }
        .role-user {
            background-color: #e0e0e0;
        }
        .role-admin {
            background-color: #ffd54f;
        }
    </style>
</head>
<body class="w3-container">

<header class="brand-header">
    <h2>Admin All Subscriptions</h2>
    <p>Logged in as: <?php echo htmlspecialchars($username); ?> (admin)</p>
</header>

<div class="admin-wrapper">

    <?php if ($error): ?>
        <div class="w3-panel w3-red"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="w3-card w3-white w3-padding">
        <h3>User Subscriptions</h3>

        <table class="w3-table w3-bordered w3-striped">
            <tr class="w3-light-grey">
                <th>User ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Plan</th>
                <th>Price</th>
                <th>Started</th>
            </tr>

            <?php foreach ($data as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['user_id']); ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td>
                    <span class="role-badge <?php echo $row['role'] === 'admin' ? 'role-admin' : 'role-user'; ?>">
                        <?php echo htmlspecialchars($row['role']); ?>
                    </span>
                </td>
                <td><?php echo $row['plan_name'] ? htmlspecialchars($row['plan_name']) : '—'; ?></td>
                <td><?php echo $row['price'] ? '$' . htmlspecialchars($row['price']) : '—'; ?></td>
                <td>
                    <?php
                        if ($row['created_at']) {
                            echo htmlspecialchars(date('F j, Y', strtotime($row['created_at'])));
                        } else {
                            echo '—';
                        }
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>

        <p class="w3-margin-top">
            <a href="home.php" class="w3-button w3-light-grey">Back to Home</a>
        </p>
    </div>

</div>

</body>
</html>
