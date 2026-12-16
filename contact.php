<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed');
}

$name = trim((string)($_POST['name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if (
    $name === '' || strlen($name) > 200 ||
    $phone === '' || strlen($phone) > 50 ||
    strlen($email) > 254 || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) ||
    $subject === '' || strlen($subject) > 200 ||
    $message === '' || strlen($message) > 10000
) {
    header('Location: contact-us.html?contact=error#contact-us-5', true, 303);
    exit;
}

$recipient = 'info@stjosephnansanacatholicparish.org';
$mailSubject = '[St.Joseph Nansana Catholic Parish] ' . $subject;
$body = "Name: {$name}\r\n"
    . "Phone: {$phone}\r\n"
    . 'Email: ' . ($email !== '' ? $email : 'Not provided') . "\r\n\r\n"
    . "Message:\r\n{$message}";

$headers = [
    'From: St.Joseph Nansana Catholic Parish <info@stjosephnansanacatholicparish.org>',
    'Content-Type: text/plain; charset=UTF-8'
];
if ($email !== '') {
    $headers[] = 'Reply-To: ' . $email;
}

if (mail($recipient, $mailSubject, $body, implode("\r\n", $headers))) {
    header('Location: contact-us.html?contact=success#contact-us-5', true, 303);
    exit;
}

header('Location: contact-us.html?contact=error#contact-us-5', true, 303);
