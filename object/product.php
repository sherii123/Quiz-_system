<?php
class product{
public $device;
public $model;
public $generation;
public $price;
function showinfo(){
echo "device". $this->device ."<br>";
echo "model". $this->model ."<br>";
echo "generation". $this->generation ."<br>";
echo "price". $this->price ."<br>";

}

}
$product1 = new product();
$product1->device = "laptop";
$product1->model = "Dell";
$product1->generation = "8th";
$product1->price = "3 million";


$product1->showinfo();

?>