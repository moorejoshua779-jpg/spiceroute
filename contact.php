<?php
// contact.php - Commuter feedback and support form
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$errors = [];
$success = '';
$senderName = $_SESSION['full_name'] ?? '';
$senderEmail = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senderName = trim($_POST['sender_name'] ?? '');
    $senderEmail = trim($_POST['sender_email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($senderName === '' || mb_strlen($senderName) < 2) {
        $errors[] = 'Please enter your name.';
    }
    if ($senderEmail === '' || !filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($subject === '') {
        $errors[] = 'Please enter a subject.';
    }
    if ($message === '' || mb_strlen($message) < 10) {
        $errors[] = 'Message must be at least 10 characters.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO contact_messages (user_id, sender_name, sender_email, subject, message)
             VALUES (:user_id, :sender_name, :sender_email, :subject, :message)'
        );
        $stmt->execute([
            'user_id' => $_SESSION['user_id'] ?? null,
            'sender_name' => $senderName,
            'sender_email' => $senderEmail,
            'subject' => $subject,
            'message' => $message,
        ]);

        $success = 'Thank you! Your message has been submitted to SpiceRoute Transit.';
        $subject = '';
        $message = '';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="panel" aria-labelledby="contact-heading">
    <h1 id="contact-heading">Contact SpiceRoute Transit</h1>
    <p class="subtitle">Report a route delay, suggest a stop update, or ask a fare question.</p>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="contact.php" novalidate>
        <div class="form-group">
            <label for="sender_name">Your Name</label>
            <input type="text" id="sender_name" name="sender_name" value="<?= htmlspecialchars($senderName, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="sender_email">Email Address</label>
            <input type="email" id="sender_email" name="sender_email" value="<?= htmlspecialchars($senderEmail, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="e.g. Delay on SG-GA-01" value="<?= htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>