<?php
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Connect without database selected
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read the SQL file
    $sql = file_get_contents('database.sql');

    // Execute the SQL commands
    $pdo->exec($sql);
    
    echo "<h1>Database setup successful!</h1>";
    echo "<p>Database 'php_crud' and table 'users' created.</p>";
    echo "<a href='index.php'>Go to Home</a>";

} catch (PDOException $e) {
    die("Setup failed: " . $e->getMessage());
}
?>
