<?php
class pen{
public  $brand;

 function __construct() {
   echo "book" ."<br>";
}
function __destruct(){
echo "copy";
}
}

$pen1 = new pen();





?>