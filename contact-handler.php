<?php
/**
 * Handles submissions from contact.php
 * If a database is configured (includes/config.php), saves the enquiry
 * to a `contact_messages` table; otherwise falls back to PHP mail().
 */
require __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contact.php');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /contact.php?status=err');
    exit;
}

/*$saved = false;

$pdo = get_db();
if ($pdo instanceof PDO) {
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO contact_messages (name, email, phone, subject, message, created_at)
             VALUES (:name, :email, :phone, :subject, :message, NOW())'
        );
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':subject' => $subject,
            ':message' => $message,
        ]);
        $saved = true;
    } catch (PDOException $e) {
        $saved = false; // fall through to email
    }
}

if (!$saved) {
    $to = CONTACT_EMAIL;
    $mailSubject = 'नवीन चौकशी: ' . ($subject !== '' ? $subject : 'सर्वसाधारण');
    $body = "नाव: $name\nईमेल: $email\nफोन: $phone\nविषय: $subject\n\nसंदेश:\n$message\n";
    $headers = 'From: no-reply@nandurbarsports.com' . "\r\n" . 'Reply-To: ' . $email;
    $saved = @mail($to, $mailSubject, $body, $headers);
}
    */

$to = CONTACT_EMAIL;
    $mailSubject = 'नवीन चौकशी: ' . ($subject !== '' ? $subject : 'सर्वसाधारण');
    $body = "नाव: $name\nईमेल: $email\nफोन: $phone\nविषय: $subject\n\nसंदेश:\n$message\n";
    $headers = 'From: no-reply@nandurbarsports.com' . "\r\n" . 'Reply-To: ' . $email;
    $saved = @mail($to, $mailSubject, $body, $headers);

header('Location: /contact.php?status=' . ($saved ? 'ok' : 'err'));
exit;
