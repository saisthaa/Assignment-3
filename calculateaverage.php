<?php
function calculateAverage(...$marks) {
    $avg = array_sum($marks) / count($marks);
    return round($avg, 2);
}

echo "Average Marks: " . calculateAverage(80, 90, 85, 70, 95);
?>
