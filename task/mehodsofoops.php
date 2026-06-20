<?php
// encapsulation
class BankAccount {

    private $balance = 0;  // hidden data

    public function deposit($amount) {
        $this->balance += $amount;
    }

    public function getBalance() {
        return $this->balance;
    }
}

$acc = new BankAccount();
$acc->deposit(1000);
echo $acc->getBalance();
?>

<!-- abstruction -->
 <?php
abstract class Shape {

    abstract function area();
}

class Rectangle extends Shape {

    public $length = 10;
    public $width = 5;

    function area() {
        return $this->length * $this->width;
    }
}

$r = new Rectangle();
echo $r->area();
?>

<!-- polymorphism -->
<?php
class Cat {
    public function sound() {
        echo "Meow<br>";
    }
}

class Cow {
    public function sound() {
        echo "Moo<br>";
    }
}

$c1 = new Cat();
$c2 = new Cow();

$c1->sound();
$c2->sound();
?>

<!-- inheritance -->
 <?php
class Animal {
    public function sound() {
        echo "Animal makes sound<br>";
    }
}

class Dog extends Animal {
    public function bark() {
        echo "Dog barks";
    }
}

$d = new Dog();
$d->sound();  // from parent
$d->bark();   // own function
?>