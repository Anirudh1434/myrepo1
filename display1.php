<?php

if (isset($_POST['calculate'])) {

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];

    switch ($operation) {
        case "add":
            $result = $num1+$num2;
            echo "Result: " . $result;
            break;
        case "subtract":
            $result = $num1-$num2;
            echo "Result: " . $result;
            break;
        case "multiply":
            $result = $num1*$num2;
            echo "Result: " . $result;
            break;
        case "divide":
            if ($num2 == 0) {
                echo "Cannot divide by zero";
            } else {
                $result = $num1/$num2;
                echo "Result: " . $result;
            }
            break;
        case "modulus":
            $result = $num1%$num2;
            echo "Result: " . $result;
            break;
        default:
            echo "Invalid operation";
    }
}
?>