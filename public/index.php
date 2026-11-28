// Alhasan Ali – 202403582 – ITCS333 Assignement 4 Submission
<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

// TODO: implement the form handling here.
$name = '';
$email = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!validate_required($name) || !validate_length($name, 2, 60)) {
        $errors['name'] = 'Name is required and must be 2-60 characters.';
    }
    if (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (!validate_required($message) || !validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message is required and must be 10-1000 characters.';
    }

    if (empty($errors)) {
        header('Location: success.php', true, 303);
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->
  <label>Name <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"></label>
  <?php if (isset($errors['name'])): ?><span><?= htmlspecialchars($errors['name']) ?></span><?php endif; ?>
  <label>Email <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"></label>
  <?php if (isset($errors['email'])): ?><span><?= htmlspecialchars($errors['email']) ?></span><?php endif; ?><br>
  <label>Message <textarea name="message"><?= htmlspecialchars($message) ?></textarea></label>
  <?php if (isset($errors['message'])): ?><span><?= htmlspecialchars($errors['message']) ?></span><?php endif; ?><br>

  <form method="post" action="index.php">
    <label>Name <input type="text" name="name"></label><br>
    <label>Email <input type="email" name="email"></label><br>
    <label>Message <textarea name="message"></textarea></label><br>
    <button type="submit">Send</button>
  </form>
</body>
</html>
