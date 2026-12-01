<?php

for ($i = 1; $i <= 5; $i++)
{
    // Print spaces
    for ($j = $i; $j < 5; $j++)
    {
        echo "&nbsp;&nbsp;";
    }

    // Print numbers
    for ($j = 1; $j <= $i; $j++)
    {
        echo $j . "&nbsp;&nbsp;";
    }

    echo "<br>";
}
?>