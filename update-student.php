<?php

include "dbconfig.php";

if (isset($_POST['update']))
{
    $stu_id = $_POST['stu_id'];

    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];

    $sql = "UPDATE students 
            SET name='$name', age='$age', email='$email' 
            WHERE id='$stu_id'";

    $result = $conn->query($sql);

    if ($result == TRUE)
    {
        echo "RECORD UPDATED SUCCESSFULLY";

        header('Location: view-student.php');
    }
    else
    {
        echo "ERROR: " . $sql . "<br>" . $conn->error;
    }
}


if (isset($_GET['id']))
{
    $stu_id = $_GET['id'];

    $sql = "SELECT * FROM students WHERE id='$stu_id'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0)
    {
        while ($row = $result->fetch_assoc())
        {
            $id = $row['id'];
            $name = $row['name'];
            $age = $row['age'];
            $email = $row['email'];
        }
?>

        <h2>Student Details update form</h2>

        <form action="" method="POST">

            <fieldset>

                <legend>Personal information:</legend>

                Name:<br>
                <input type="text" name="name"
                       value="<?php echo $name; ?>">
                <br>

                <input type="hidden" name="stu_id"
                       value="<?php echo $id; ?>">

                Age:<br>
                <input type="text" name="age"
                       value="<?php echo $age; ?>">
                <br>

                Email:<br>
                <input type="email" name="email"
                       value="<?php echo $email; ?>">
                <br><br>

                <input type="submit" value="update" name="update">

            </fieldset>

        </form>

<?php
    }
    else
    {
        header('Location: view-student.php');
    }
}

?>