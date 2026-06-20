<?php
class animal{
public $name;
public $structure;

function showinfo(){
echo "name:" .$this->name ."<br>";
echo "structure:" .$this->structure."<br>";
}
}


class dog extends animal{

    function showbasicinfo(){
$this->showinfo();
    }
}

$animal1 = new animal();
$dog1 = new dog();
$animal1->name = "cat" ."<br>";
$animal1->structure = "four legs";
$animal1->showinfo();
    ?>