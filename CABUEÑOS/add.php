<?php include "db1.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Add Student</h2>
    <a href="view.php>View Student List"></a><br><br>

    <from method="POST">
        Name: <input type="text" name="name"><br><br>
        Course: <input type="text" name="course"><br><br>
        <button type="submit" nam="save">save</button>
    </from>



    <?php
    if (isset($_POST['save'])) {
        $name = $_POST['name'];
        $course = $_POST['course'];

        $sql = "INSERT INTO student (name, course) VALUES ('$name', '$course')";

        mysqli_query($conn, $sql);

        header("location: add.php");
    }

    ?>
</body>

</html>