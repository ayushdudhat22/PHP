<!DOCTYPE html>
<html>
<body>

<form method="post">
    Select Shape:
    <select name="shape">
        <option value="1">Rectangle</option>
        <option value="2">Triangle</option>
        <option value="3">Circle</option>
    </select><br><br>

    Enter Length:
    <input type="number" step="any" name="a" required><br><br>

    Enter Width / Radius:
    <input type="number" step="any" name="b" required><br><br>

    <input type="submit" name="submit" value="Find Area">
</form>

<!--  -->
<?php

if(isset($_POST['submit']))
{
    $shape = $_POST['shape'];
    $a = $_POST['a'];
    $b = $_POST['b'];

    switch($shape)
    {
        case 1:
            echo "Rectangle Area = " . ($a * $b);
            break;

        case 2:
            echo "Triangle Area = " . (0.5 * $a * $b);
            break;

        case 3:
            echo "Circle Area = " . (3.14 * $a * $a);
            break;

        default:
            echo "Invalid Shape";
    }
}
?>

</body>
</html>
