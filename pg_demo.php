<?php

$pgHost = 'localhost';
$pgPort = '5432';
$pgDb   = 'fashion_pg';
$pgUser = 'your_pg_username';
$pgPass = 'your_pg_password';

$error = '';
$rows  = [];

try {
    
    $dsn = "pgsql:host=$pgHost;port=$pgPort;dbname=$pgDb";
    $pdo = new PDO($dsn, $pgUser, $pgPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    
    $stmt = $pdo->query("
        SELECT id, username, note, created_at
        FROM style_notes
        ORDER BY created_at DESC
        LIMIT 10
    ");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = 'PostgreSQL connection/query error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>PostgreSQL Demo - Extra Credit</title>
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
            background-color: #0b7a34;
            color: #fff;
            padding: 15px 30px;
        }
        .brand-header h2 {
            margin: 0;
        }
        .wrapper {
            max-width: 800px;
            margin: 20px auto;
        }
    </style>
</head>
<body class="w3-container">

<header class="brand-header">
    <h2>Your Outfit for the Day</h2>
    <p>Extra Credit: PostgreSQL Demo</p>
</header>

<div class="wrapper">

    <?php if ($error): ?>
        <div class="w3-panel w3-red">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php else: ?>
        <div class="w3-card w3-white w3-padding">
            <h3>Style Notes (from PostgreSQL)</h3>
            <p class="w3-small">
                This page uses <strong>PDO with PostgreSQL</strong> to fetch records
                from the <code>style_notes</code> table in the <code>fashion_pg</code> database.
            </p>

            <?php if (empty($rows)): ?>
                <p>No style notes found.</p>
            <?php else: ?>
                <table class="w3-table w3-bordered w3-striped">
                    <tr class="w3-light-grey">
                        <th>ID</th>
                        <th>Username</th>
                        <th>Note</th>
                        <th>Created</th>
                    </tr>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['id']); ?></td>
                            <td><?php echo htmlspecialchars($r['username']); ?></td>
                            <td><?php echo htmlspecialchars($r['note']); ?></td>
                            <td><?php echo htmlspecialchars($r['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>

            <p class="w3-margin-top">
                <a href="home.php" class="w3-button w3-light-grey">Back to Home</a>
            </p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
