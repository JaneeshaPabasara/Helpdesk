<?php
$serverName = "MySQL:3306"; 
$username = "root"; 
$password = ""; 
$db = "helpdesk";


$dsn = "sqlsrv:Server=$serverName;Database=$db";

try {
    // Create new PDO instance
    $conn = new PDO($dsn, $username, $password);
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection successful!";
    

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

// close connection
$con = null;
?>
