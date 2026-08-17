<!-- html and php in one file -->


<!DOCTYPE HTML>
<html>

<body>
    <!-- handling of the form -->
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        //save values
        $name = htmlspecialchars($_POST['fullname']);
        $email = htmlspecialchars($_POST['email']);

        if (empty($name)) {
            echo "Please input your name.<br>";
        } elseif (empty($email)) {
            echo "Please input your email.<br>";
        } else {
            echo "Welcome $name<br>";
            echo "Your email address is: $email<br>";
        }
    }
    echo "<br>";
    ?>
    <!-- first part of the form -->
    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        name: <input name="fullname" type="text"><br>
        email: <input name="email" type="text"><br>
        <input type="submit">
    </form>
</body>

</html>