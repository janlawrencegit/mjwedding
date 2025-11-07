<?php
// Database Setup Script
echo "<h1>Database Setup</h1>";

// Try different password combinations
$passwords = ['', 'root', 'password', 'secret', 'herd'];
$connected = false;
$correctPassword = '';

foreach ($passwords as $pass) {
    try {
        $conn = new PDO("mysql:host=127.0.0.1", "root", $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color: green;'>✓ Connected with password: '" . ($pass === '' ? '(empty)' : $pass) . "'</p>";
        $correctPassword = $pass;
        $connected = true;

        // Create database
        $conn->exec("CREATE DATABASE IF NOT EXISTS event_landing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<p style='color: green;'>✓ Database 'event_landing' created/verified</p>";

        // Import SQL
        $sql = file_get_contents('database.sql');
        $conn->exec("USE event_landing");
        $conn->exec($sql);
        echo "<p style='color: green;'>✓ Database tables imported successfully</p>";

        echo "<h2 style='color: green;'>Setup Complete!</h2>";
        echo "<p>Update config/database.php with password: <strong>" . ($pass === '' ? '""' : $pass) . "</strong></p>";
        echo "<p><a href='index.php'>Go to your event page →</a></p>";

        break;
    } catch(PDOException $e) {
        echo "<p style='color: red;'>✗ Password '" . ($pass === '' ? '(empty)' : $pass) . "' failed: " . $e->getMessage() . "</p>";
    }
}

if (!$connected) {
    echo "<h2 style='color: red;'>Could not connect with any password</h2>";
    echo "<p>Please check Herd settings for MySQL password</p>";
}
?>
