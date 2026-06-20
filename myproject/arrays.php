<?php

// arrays
// indexed array(number-based keys)
$fruits =["appple","mango","orange"];
echo $fruits[0]."<br>";

// associative array(key=>value)
$student =[
    "name"=> "Ali",
     "age"=>  16,
     "class" => "10th"
];
echo $student["age"]."<br>";

// multidimensional array(array inside array)
$employers=[
    ["Ali" , 16],
    ["Ahmed" , 17],
    ["Saad" , 18]
];
echo $employers[2][0];
