<?php
$string = 'php is a popular general purpose scripting language';
$length=strlen($string);
echo "<strong>Length of the string :</strong> $length\n";echo "<br/><br/>";


$wordC = str_word_count($string);
echo "<strong>The  No of String is :</strong> $wordC\n";
echo "<br/><br/>";


$revString = strrev($string);
echo "<strong>The Reversed String is :</strong> $revString\n";
echo "<br/><br/>";

$searchStr = "popular";
if (stripos($string, $searchStr) !== false)
{
    echo "<strong>The string </strong>'$searchStr'<strong> was found in the input string.</strong>";
}
else
{
    echo "<strong>The string </strong>'$searchStr'<strong> was not found in the input string.</strong>";
}
?>