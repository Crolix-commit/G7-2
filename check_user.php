<?php
require 'db.php';
header('Content-Type: application/json');

$username = isset($_GET['username']) ? trim($_GET['username']) : '';
$email = isset($_GET['email']) ? trim($_GET['email']) : '';

$response = [
    'usernameTaken' => false,
    'emailTaken' => false
];

if ($username !== '') {
    $response['usernameTaken'] = isUsernameTaken($username);
}
if ($email !== '') {
    $response['emailTaken'] = isContactInfoTaken($email);
}

echo json_encode($response); 