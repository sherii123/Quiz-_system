<?php

// Array of month names
$months = array("January", "February", "March", "April", "May", "June");

// Value to be deleted
$delete = "March";

// New array to store remaining months
$result = array();

// Using foreach loop
foreach ($months as $month) {
    if ($month != $delete) {
        $result[] = $month;
    }
}

// Display result
echo "Array after deleting value:<br>";
foreach ($result as $m) {
    echo $m . "<br>";
}
?>
