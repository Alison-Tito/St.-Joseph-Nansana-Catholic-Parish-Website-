<?php

$redirectUrl = '/mass.html?contact=error#cta-1';

function redirectToContactForm($url)
{
    header('Location: ' . $url, true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed');
}

$name = trim(isset($_POST['name']) ? (string)$_POST['name'] : '');
$contact = trim(isset($_POST['contact']) ? (string)$_POST['contact'] : '');
$email = trim(isset($_POST['email']) ? (string)$_POST['email'] : '');
$message = trim(isset($_POST['message']) ? (string)$_POST['message'] : '');

if (
    $name === '' ||
    strlen($name) > 200 ||
    $contact === '' ||
    strlen($contact) > 50 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 254 ||
    $message === '' ||
    strlen($message) > 10000
) {
    redirectToContactForm($redirectUrl);
}

$recipient = 'info@stjosephnansanacatholicparish.org';
$subject = 'Message from the Mass page contact form';
$body = "Name: {$name}\r\nContact Number: {$contact}\r\nEmail: {$email}\r\n\r\nMessage:\r\n{$message}";
$headers = [
    'From: St. Joseph Nansana Catholic Parish <info@stjosephnansanacatholicparish.org>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8'
];

if (mail($recipient, $subject, $body, implode("\r\n", $headers))) {
    redirectToContactForm('/mass.html?contact=success#cta-1');
}

redirectToContactForm($redirectUrl);
