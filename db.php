<?php
$host = 'localhost';
$db   = 'user_auth';
$user = 'root';
$pass = ''; // default password in XAMPP is blank
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper functions for database operations
function getUserByUsername($username) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    return $stmt->fetch();
}

function getUserByContactInfo($contactInfo) {
    global $pdo;
    // Check if the input looks like an email address
    $contactInfo = trim($contactInfo);
    // Add logging to see the input contact info
    error_log("Attempting to find user by contact info: " . $contactInfo);
    if (filter_var($contactInfo, FILTER_VALIDATE_EMAIL)) {
        // Add logging for email query
        error_log("Querying for email: SELECT * FROM users WHERE LOWER(contact_info) = LOWER('" . $contactInfo . "') AND contact_type = 'email'");
        $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(contact_info) = LOWER(?) AND contact_type = 'email'");
    } else {
        // Assume it could be a phone number or other contact info
        // Add logging for non-email query
        error_log("Querying for non-email contact info: SELECT * FROM users WHERE LOWER(contact_info) = LOWER('" . $contactInfo . "')");
        $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(contact_info) = LOWER(?)" );
    }
    $stmt->execute([$contactInfo]);
    $user = $stmt->fetch();
    // Add logging for query result
    error_log("Query result: " . print_r($user, true));
    return $user;
}

function createUser($userData) {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO users (fullname, birthday, contact_type, contact_info, username, password)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    return $stmt->execute([
        $userData['fullname'],
        $userData['birthday'],
        $userData['contactType'],
        $userData['contactInfo'],
        $userData['username'],
        $userData['password']
    ]);
}

function updateUser($username, $updateData) {
    global $pdo;
    $fields = [];
    $values = [];
    
    foreach ($updateData as $key => $value) {
        $fields[] = "`$key` = ?";
        $values[] = $value;
    }
    
    $values[] = $username;
    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($values);
}

function createResetToken($userId) {
    global $pdo;
    $token = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare("
        INSERT INTO reset_tokens (user_id, token, expiry)
        VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))
    ");
    $stmt->execute([$userId, $token]);
    return $token;
}

function validateResetToken($token) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT u.*, rt.expiry 
        FROM reset_tokens rt
        JOIN users u ON rt.user_id = u.id
        WHERE rt.token = ? AND rt.expiry > NOW()
    ");
    $stmt->execute([$token]);
    return $stmt->fetch();
}

function deleteResetToken($token) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM reset_tokens WHERE token = ?");
    return $stmt->execute([$token]);
}

function getAllUsers() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM users");
    return $stmt->fetchAll();
}
?>
