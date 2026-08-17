<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Feedback Form</title>
</head>

<body>
    <h2>Submit Your Feedback</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = trim($_POST['username'] ?? '');
        $comments = trim($_POST['comments'] ?? '');

        if (empty($username)) {
            echo "<p style='color: red;'>Please enter your name.</p>";
        } elseif (empty($comments)) {
            echo "<p style='color: red;'>Please provide your feedback before submitting.</p>";
        } else {
            $safe_user = htmlspecialchars($username);
            $safe_comments = nl2br(htmlspecialchars($comments));

            echo "<div style='border: 1px solid #ccc; padding: 12px; margin-bottom: 15px;'>";
            echo "<p><strong>Thank you for your feedback, {$safe_user}!</strong></p>";
            echo "<p><strong>Your message:</strong><br>{$safe_comments}</p>";
            echo "</div>";
        }
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label for="username">Your Name:</label><br>
        <input type="text" id="username" name="username"><br><br>

        <label for="comments">Comments / Feedback:</label><br>
        <textarea id="comments" name="comments" rows="5" cols="40"></textarea><br><br>

        <input type="submit" value="Submit Feedback">
    </form>
</body>

</html>