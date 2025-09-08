<?php
// Step 1:Include the configuration file that contains database connection parameters
require_once "config.php";

// Step 2: Try to establish a connection to the MySQL database using PDO
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    // Set the PDO error mode to exception to handle errors gracefully
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If there is an error in the connection, display an error message and terminate the script
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>