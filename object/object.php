<?php
class student
{
public  $name;
public  $email;
public  $CNIC;
function showinfo() {
    echo "name" . $this->name ."<br>";
    echo "email" . $this->email ."<br>";
    echo "CNIC" . $this->CNIC ."<br>";   
}   
}
$student1 = new student();


$student1->name = "sara";
$student1->email = "sara@gmail.com";
$student1->CNIC = "35201-7953216-0";


$student1->showinfo();





?>