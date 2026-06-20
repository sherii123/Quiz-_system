<?php
$i = 1;

while ($i <= 8) {
    $j = 1;

    while ($j <= $i) {
        echo "*";
        $j++;
    }

    echo "<br>"; // move to next line
    $i++;
}
?>