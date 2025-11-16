<?php
$num1 = 15.567;
$num2 = 7.234;

$num1r = round($num1, 2);
$num2r = round($num2, 2);

echo "Addition: $num1r + $num2r = " . round($num1r + $num2r, 2) . "<br>";
echo "Subtraction: $num1r - $num2r = " . round(abs($num1r - $num2r), 2) . "<br>";
echo "Multiplication: $num1r × $num2r = " . round($num1r * $num2r, 2) . "<br>";
echo "Division: $num1r ÷ $num2r = " . round($num1r / $num2r, 2);
?>