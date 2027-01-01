<!DOCTYPE html>
<html>
<body>

<form method="post">
    Enter Day Number (1 to 7):
    <input type="number" name="day" required>
    <input type="submit" name="submit" value="Find Day">
</form>

<!--  -->
<?php

if(isset($_POST['submit']))
{
    $day = $_POST['day'];

    switch($day)
    {
        case 1:
            echo "Monday";
            break;

        case 2:
            echo "Tuesday";
            break;

        case 3:
            echo "Wednesday";
            break;

        case 4:
            echo "Thursday";
            break;

        case 5:
            echo "Friday";
            break;

        case 6:
            echo "Saturday";
            break;

        case 7:
            echo "Sunday";
            break;

        default:
            echo "Invalid Day Number";
    }
}
?>

</body>
</html>
