<!DOCTYPE html>
<html>

<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!empty($_POST['courses'])) {
            $course = htmlspecialchars($_POST['courses']);
            echo "The course you chose is: $course";
        } else {
            echo "Please submit a course before submitting.";
        }
    }

    ?>
    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label>Choose a course</label>
        <select name="courses">
            <option value="">-- Choose a Course --</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Technology">Information Technology</option>
            <option value="Data Science">Data Science</option>
        </select>
        <br>
        <input type="submit">
    </form>
</body>

</html>