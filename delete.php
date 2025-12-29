<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        if ($stmt->rowCount() > 0) {
            header("Location: index.php?msg=User+deleted+successfully");
        } else {
            header("Location: index.php?error=User+not+found+or+already+deleted");
        }
        exit();
    } catch (PDOException $e) {
        die("Error deleting record: " . $e->getMessage() . " <a href='index.php'>Back</a>");
    }
} else {
    header("Location: index.php");
    exit();
}
?>
