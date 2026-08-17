<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Password Validation</title>
</head>

<body>
    <h2>Password Validation</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($password) || empty($confirm_password)) {
            echo "<p style='color: red;'>All fields are required.</p>";
        } elseif (strlen($password) < 8) {
            echo "<p style='color: red;'>Password must be at least 8 characters long.</p>";
        } elseif (!preg_match('/[0-9]/', $password)) {
            echo "<p style='color: red;'>Password must contain at least one number.</p>";
        } elseif (!preg_match('/[\W_]/', $password)) {
            echo "<p style='color: red;'>Password must contain at least one special character.</p>";
        } elseif ($password !== $confirm_password) {
            echo "<p style='color: red;'>Passwords do not match.</p>";
        } else {
            echo "<p style='color: green;'><strong>Success:</strong> Password is valid and matches!</p>";
        }
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password"><br><br>

        <label for="confirm_password">Confirm Password:</label><br>
        <input type="password" id="confirm_password" name="confirm_password"><br><br>

        <input type="submit" value="Validate Password">
    </form>
</body>

</html>