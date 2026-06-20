<?php
function sortArray($arr) {
    sort($arr); // built-in function to sort array
    return $arr;
}

// Example usage
$numbers = array(5, 2, 9, 1, 7) ;

$sortedArray = sortArray($numbers);

// Display sorted array
foreach ($sortedArray as $num) {
    echo $num . "<br>";
}
?>