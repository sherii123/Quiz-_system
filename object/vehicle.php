<?php
class vehicle{
public $speed;
public $color;
function __construct($speed , $color)

{
     $this->speed  ."<br>";
     $this->color  . "<br>";
}
}
class car extends vehicle{
    function start(){
        echo "car speed" . $this->speed ."<br>";
        echo " car color" . $this->color ."<br>";
    }
}
class bike extends vehicle{
function start(){
echo " bike speed" . $this->speed ."<br>";
 echo "bike color" . $this->color ."<br>";

}
}
$car = new car(70 , "black");
$bike = new bike(90 , "white");

$car->start();
$bike->start();
?>