<!-- php code -->

<?php
if ($_POST) {
    $name = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    echo "Welcome $name<br>";
    echo "Your email address is: $email<br>";
} else {
    echo "No data submitted. Please submit the form first.";
}
?>