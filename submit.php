<?php
function clean($value) {
  return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$course = clean($_POST['course'] ?? '');
$bio = clean($_POST['bio'] ?? '');

$errors = [];

if (!$name) $errors[] = "Name is required.";
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required.";
if (!$phone) $errors[] = "Phone number is required.";
if (!$course) $errors[] = "Course selection required.";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application Submitted</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <div class="container">
    <h1>Application Result</h1>

    <?php if ($errors): ?>
      <div class="result-box" style="background:#ffe6e6;">
        <h2 style="color:#d63031;">Submission Failed</h2>
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="index.html"><button style="margin-top:10px;">Go Back</button></a>
      </div>
    <?php else: ?>
      <div class="result-box">
        <h2>Thank You, <?php echo $name; ?>!</h2>
        <p>Your application has been successfully submitted. Here’s what you provided:</p>
        <div class="result-item"><strong>Name:</strong> <?php echo $name; ?></div>
        <div class="result-item"><strong>Email:</strong> <?php echo $email; ?></div>
        <div class="result-item"><strong>Phone:</strong> <?php echo $phone; ?></div>
        <div class="result-item"><strong>Course:</strong> <?php echo $course; ?></div>
        <div class="result-item"><strong>Bio:</strong> <?php echo nl2br($bio); ?></div>
        <a href="index.html"><button style="margin-top:20px;">Submit Another Response</button></a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
