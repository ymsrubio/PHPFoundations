<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hobbies Selection</title>
</head>

<body>
    <h2>Select Your Hobbies</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!empty($_POST['hobbies'])) {
            echo "<strong>Your selected hobbies:</strong><br>";
            echo "<ul>";
            foreach ($_POST['hobbies'] as $hobby) {
                $clean_hobby = htmlspecialchars($hobby);
                echo "<li>{$clean_hobby}</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>Please select at least one hobby.</p>";
        }
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label><br>
        <label><input type="checkbox" name="hobbies[]" value="Gaming"> Gaming</label><br>
        <label><input type="checkbox" name="hobbies[]" value="Coding"> Coding</label><br>
        <label><input type="checkbox" name="hobbies[]" value="Music"> Music</label><br>
        <label><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label><br><br>
        <input type="submit" value="Submit Hobbies">
    </form>
</body>

</html>