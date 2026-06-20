<?php
class employee1{
public $name;
public $salary;
public $toalsalary;

function showinfo(){
    echo "name:". $this->name ."<br>";
    echo "salary:". $this->salary."<br>";
    echo "totalsalary(Manager):". $this->totalsalary."<br>";
}
}
$employee1 = new employee1();
$employee1->name = "Ali";
$employee1->salary = "50000";
$employee1->totalsalary = "60000";

$employee1->showinfo();


class employee2 extends employee1{
    public $overtime;

    function showinfo(){
        echo "overtime". $this->overtime ."<br>";
    }
}
$emloyee2 = new employee2();
$employee2->overtime = "5000";
$employee2->showinfo();


?>