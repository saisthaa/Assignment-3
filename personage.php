<?php
$birthdate = "2000-05-15";
$currentDate = date("Y-m-d");

$age = date_diff(date_create($birthdate), date_create($currentDate))->y;

echo "Birthdate: " . date("F d, Y", strtotime($birthdate)) . "<br>";
echo "Current Date: " . date("F d, Y") . "<br>";
echo "Age: $age years old";
?>