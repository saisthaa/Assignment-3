<?php
$students = [
    ["name" => "Nami", "age" => 20, "faculty" => "BCA"],
    ["name" => "Luci", "age" => 19, "faculty" => "BCSIT"],
    ["name" => "Eric", "age" => 21, "faculty" => "BBA"]
];

foreach ($students as $index => $s) {
    echo "Student " . ($index + 1) . ": {$s['name']}, Age: {$s['age']}, 
    Faculty: {$s['faculty']}<br>";
}
?>