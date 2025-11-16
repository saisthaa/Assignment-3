<?php
$marks = [
    "Internet Technology" => 85,
    "Data Structure" => 78,
    "Database" => 92,
    "Java Programming" => 88
];

$total = array_sum($marks);
$avg = $total / count($marks);
$percentage = $avg;

if ($percentage >= 80) $grade = "A";
elseif ($percentage >= 60) $grade = "B";
elseif ($percentage >= 40) $grade = "C";
else $grade = "F";

echo "MARK SHEET<br><br>";
foreach ($marks as $sub => $m) {
    echo "$sub: $m<br>";
}
echo "----------------------<br>";
echo "Total Marks: $total<br>";
echo "Average: $avg<br>";
echo "Percentage: $percentage%<br>";
echo "Grade: $grade<br>";
?>