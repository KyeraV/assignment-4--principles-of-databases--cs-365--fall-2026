<?php

require_once 'config.php';

// Establishes a connection to the database
function connectDB() {
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    $connection->set_charset('utf8mb4');

    // Sets up the AES encryption mode and key
    $connection->query("SET block_encryption_mode = 'aes-256-cbc'");
    $connection->query("SET @key_str = UNHEX(SHA2('123Blue321', 512))");

    return $connection;
}

// Searches the database for matching entries
function searchEntries($connection, $searchTerm) {
    $pattern = '%' . $searchTerm . '%';

    $sql = "SELECT websiteName, websiteURL, email, username, CAST(AES_DECRYPT(password, @key_str, initVector) AS CHAR) AS password, comment, timestamp
            FROM logsInto JOIN website USING (websiteID) JOIN user USING (userID) WHERE websiteName LIKE ?
            OR websiteURL LIKE ? OR email LIKE ? OR username LIKE ? OR CAST(AES_DECRYPT(password, @key_str, initVector) AS CHAR) LIKE ?
            OR comment LIKE ? OR timestamp LIKE ?";

    $stmt = $connection->prepare($sql);

    $stmt->bind_param("sssssss", $pattern, $pattern, $pattern, $pattern, $pattern, $pattern, $pattern,);

    $stmt->execute();

    return $stmt->get_result();
}