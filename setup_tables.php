<?php


require_once 'db.php';

try {
    $pdo = getPDO();


    $pdo->exec("
        CREATE TABLE IF NOT EXISTS registration (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin','user') NOT NULL DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS subscription_plan (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            price_monthly DECIMAL(8,2) NOT NULL,
            description TEXT
        )
    ");

    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS user_subscription (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            plan_id INT NOT NULL,
            size_preference VARCHAR(50),
            style_preference VARCHAR(100),
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES registration(id) ON DELETE CASCADE,
            FOREIGN KEY (plan_id) REFERENCES subscription_plan(id) ON DELETE CASCADE
        )
    ");

    
    $stmt = $pdo->query("SELECT COUNT(*) AS c FROM subscription_plan");
    $count = $stmt->fetch()['c'] ?? 0;

    if ($count == 0) {
        $pdo->exec("
            INSERT INTO subscription_plan (name, price_monthly, description) VALUES
            ('Basic Box', 39.99, '1-2 curated pieces monthly'),
            ('Premium Box', 69.99, '3-4 premium curated pieces monthly'),
            ('VIP Box', 99.99, '5+ designer items and accessories')
        ");
    }

    echo "Tables created/verified successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
