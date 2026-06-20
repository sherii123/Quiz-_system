<?php
class calculator{
    public function __call($name,$arguments)
    {
        if($name=="add"){
            return array_sum($arguments);
        }
    }
}
$calc = new calculator();

echo $calc->add(2,3)."<br>";
echo $calc->add(2,3,4,5);




?>