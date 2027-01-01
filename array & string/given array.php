
<?php
$num = array(40, 70, 20, 90, 50);

$max = $num[0];

for($i=1; $i<5; $i++)
{
    if($num[$i] > $max)
    {
        $max = $num[$i];
    }
}

echo "Highest Number = " . $max;
?>
