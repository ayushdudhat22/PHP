
<?php
$marks = array(55, 60, 75, 80, 90);

echo "Even Marks:<br>";

foreach($marks as $m)
{
    if($m % 2 == 0)
    {
        echo $m . "<br>";
    }
}
?>
