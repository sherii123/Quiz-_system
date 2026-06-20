<?php
$months = array("jan" , "feb" , "march" , "april");
echo " original array.<br>";
print_r  ($months);


unset($months[2]);

echo "array after removing march"."<br>";
print_r ($months);






?>