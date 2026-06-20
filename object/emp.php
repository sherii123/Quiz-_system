<?php
class employee{
    protected $name;
   function __construct($name)
    {
          $this->name = $name;
}
// work function is used to override
 function work(){
echo $this->name ." is working .<br>" ;
}
}

class manager extends employee{
 function work(){
    echo $this->name . " is managing a team.<br>";
}
}
class developer extends manager{
    function work(){
        echo $this->name ." is developer.<br>";
    }
}

// for creating objects
$manager = new manager("Ali");
$developer = new developer("sara");

    //for  calling purpose
$manager-> work(); 
$developer-> work();
?>